<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{

    public function index(Request $request)
    {
        $isAdmin = Auth::user() && Auth::user()->isAdmin();
        $tab = $request->query('tab', 'active');
        if (! in_array($tab, ['active', 'archived'], true)) {
            $tab = 'active';
        }
        if (! $isAdmin) {
            $tab = 'active';
        }

        $search = $request->query('search');
        $categoryFilter = $request->query('category');
        $stockFilter = $request->query('stock', 'all');

        $products = Product::with('category')
            ->when($tab === 'archived', fn ($q) => $q->archived(), fn ($q) => $q->active())
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('sku', 'like', '%' . $search . '%');
                });
            })
            ->when($categoryFilter, fn ($q) => $q->where('category_id', $categoryFilter))
            ->when($stockFilter === 'in', fn ($q) => $q->whereColumn('stock', '>', 'reorder_point'))
            ->when($stockFilter === 'low', fn ($q) => $q->where('stock', '>', 0)->whereColumn('stock', '<=', 'reorder_point'))
            ->when($stockFilter === 'out', fn ($q) => $q->where('stock', '<=', 0))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $activeCount = Product::active()->count();
        $archivedCount = Product::archived()->count();

        return view('inventory.index', compact('products', 'categories', 'activeCount', 'archivedCount', 'isAdmin', 'tab', 'search', 'categoryFilter', 'stockFilter'));
    }

    public function create()
    {
        return redirect()->route('inventory.index', ['open' => 'add']);
    }

    public function store(Request $request)
    {
        // Prices arrive from the form in pesos (e.g. 25.00); stored as integer centavos.
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:255', 'unique:products,sku'],
            'barcode' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'reorder_point' => ['required', 'integer', 'min:0'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('inventory.index')
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'add');
        }

        $validated = $validator->validated();

        $validated['selling_price'] = (int) round((float) $validated['price'] * 100);
        $validated['cost_price'] = isset($validated['cost_price']) && $validated['cost_price'] !== null
            ? (int) round((float) $validated['cost_price'] * 100)
            : 0;
        unset($validated['price']);

        if (empty($validated['sku'])) {
            $category = Category::find($validated['category_id']);
            $letters = preg_replace('/[^A-Za-z]/', '', $category ? $category->name : '');
            $prefix = strtoupper(substr($letters, 0, 3));
            $count = Product::where('sku', 'like', $prefix . '-%')->count();
            $validated['sku'] = $prefix . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        }
        if (empty($validated['barcode'])) {
            $validated['barcode'] = null;
        }

        $product = DB::transaction(function () use ($validated) {
            $product = Product::create($validated);

            if ((int) $validated['stock'] > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'type' => 'initial',
                    'qty_change' => (int) $validated['stock'],
                    'stock_before' => 0,
                    'stock_after' => (int) $validated['stock'],
                    'note' => 'Opening stock',
                    'user_id' => Auth::id(),
                ]);
            }

            return $product;
        });

        return redirect()->route('inventory.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return redirect()->route('inventory.index', ['edit' => $product->id]);
    }

    public function update(Request $request, Product $product)
    {
        // Prices arrive from the form in pesos (e.g. 25.00); stored as integer centavos.
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($product->id)],
            'barcode' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'reorder_point' => ['required', 'integer', 'min:0'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('inventory.index')
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'edit')
                ->with('edit_product_id', $product->id);
        }

        $validated = $validator->validated();

        $validated['selling_price'] = (int) round((float) $validated['price'] * 100);
        $validated['cost_price'] = isset($validated['cost_price']) && $validated['cost_price'] !== null
            ? (int) round((float) $validated['cost_price'] * 100)
            : 0;
        unset($validated['price']);

        if (empty($validated['sku'])) {
            $validated['sku'] = $product->sku;
        }
        if (empty($validated['barcode'])) {
            $validated['barcode'] = null;
        }

        $product->update($validated);

        return redirect()->route('inventory.index')->with('success', 'Product updated successfully.');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'qty_change' => ['required', 'integer', 'not_in:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $before = (int) $product->stock;
        $after = $before + (int) $validated['qty_change'];

        DB::transaction(function () use ($product, $validated, $before, $after) {
            $product->update(['stock' => $after]);
            StockMovement::create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'type' => 'adjustment',
                'qty_change' => (int) $validated['qty_change'],
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => $validated['note'] ?? null,
                'user_id' => Auth::id(),
            ]);
        });
        return back()->with('success', 'Stock adjusted successfully.');
    }

    public function archive(Product $product)
    {
        $product->update(['archived' => true]);

        return back()->with('success', 'Product archived.');
    }

    public function restore(Product $product)
    {
        $product->update(['archived' => false]);

        return back()->with('success', 'Product restored.');
    }

    public function storeCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('inventory.index')->withErrors($validator)->withInput()->with('modal', 'categories');
        }

        $name = trim($validator->validated()['name']);
        if (Category::whereRaw('LOWER(name) = ?', [strtolower($name)])->exists()) {
            return redirect()->route('inventory.index')->withErrors(['name' => 'A category with this name already exists.'])->withInput()->with('modal', 'categories');
        }

        Category::create(['name' => $name]);

        return redirect()->route('inventory.index')->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('inventory.index')->withErrors($validator)->withInput()->with('modal', 'categories');
        }

        $name = trim($validator->validated()['name']);
        if (Category::whereRaw('LOWER(name) = ?', [strtolower($name)])->where('id', '!=', $category->id)->exists()) {
            return redirect()->route('inventory.index')->withErrors(['name' => 'A category with this name already exists.'])->withInput()->with('modal', 'categories')->with('category_modal_context', 'rename');
        }

        $category->update(['name' => $name]);

        return redirect()->route('inventory.index')->with('success', 'Category renamed successfully.');
    }

    public function stockHistory(Request $request)
    {
        $search = $request->query('search');
        $type = $request->query('type');

        $movements = StockMovement::when($search, fn ($q) => $q->where('product_name', 'like', '%' . $search . '%'))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('inventory.stock-history', compact('movements', 'search', 'type'));
    }
}
