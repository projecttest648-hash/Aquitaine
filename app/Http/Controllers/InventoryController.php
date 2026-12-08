<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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

        if ($isAdmin && $request->filled('adjust')) {
            $productIds = Product::active()->orderBy('name')->pluck('id');
            $position = $productIds->search((int) $request->query('adjust'));
            if ($position !== false) {
                $request->query->set('page', intdiv($position, 10) + 1);
            }
        }

        $products = Product::with('category')
            ->when($tab === 'archived', fn ($q) => $q->archived(), fn ($q) => $q->active())
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('sku', 'like', '%'.$search.'%');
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
        $archivedProducts = $isAdmin
            ? Product::archived()->with('category')->orderBy('name')->get()
            : collect();
        $productSequences = Product::query()->pluck('sku')->reduce(function (array $sequences, string $sku): array {
            [$prefix, $sequence] = array_pad(explode('-', $sku, 2), 2, '');

            if (ctype_digit($sequence)) {
                $sequences[$prefix] = max($sequences[$prefix] ?? 0, (int) $sequence);
            }

            return $sequences;
        }, []);
        $categoryProductIds = $categories->mapWithKeys(function (Category $category) use ($productSequences): array {
            $prefix = $this->productIdPrefix($category->name);

            return [$category->id => [
                'prefix' => $prefix,
                'next_sequence' => ($productSequences[$prefix] ?? 0) + 1,
            ]];
        });
        $activeCount = Product::active()->count();
        $archivedCount = Product::archived()->count();

        return view('inventory.index', compact('products', 'categories', 'archivedProducts', 'categoryProductIds', 'activeCount', 'archivedCount', 'isAdmin', 'tab', 'search', 'categoryFilter', 'stockFilter'));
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
            'unit_price' => ['required', 'numeric', 'min:0'],
            'price' => ['required', 'numeric', 'min:0', 'gte:unit_price'],
            'stock' => ['required', 'integer', 'min:0'],
        ], [
            'price.gte' => 'Selling Price cannot be lower than Unit Price.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('inventory.index')
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'add');
        }

        $validated = $validator->validated();

        $validated['unit_price'] = (int) round((float) $validated['unit_price'] * 100);
        $validated['selling_price'] = (int) round((float) $validated['price'] * 100);
        $validated['cost_price'] = 0;
        $validated['reorder_point'] = 5;
        unset($validated['price']);

        if (empty($validated['sku'])) {
            $category = Category::find($validated['category_id']);
            $validated['sku'] = $this->nextProductIdForCategory($category);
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

        $this->logAdminActivity('Added product', 'Product: '.$product->name.' · Category: '.$product->category()->value('name').' · Stock: '.$product->stock);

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
            'unit_price' => ['required', 'numeric', 'min:0'],
            'price' => ['required', 'numeric', 'min:0', 'gte:unit_price'],
        ], [
            'price.gte' => 'Selling Price cannot be lower than Unit Price.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('inventory.index')
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'edit')
                ->with('edit_product_id', $product->id);
        }

        $validated = $validator->validated();
        $oldUnitPrice = (int) $product->unit_price;
        $oldSellingPrice = (int) $product->selling_price;
        $newUnitPrice = (int) round((float) $validated['unit_price'] * 100);
        $newSellingPrice = (int) round((float) $validated['price'] * 100);
        $product->update([
            'unit_price' => $newUnitPrice,
            'selling_price' => $newSellingPrice,
        ]);

        if ($oldUnitPrice !== $newUnitPrice || $oldSellingPrice !== $newSellingPrice) {
            $this->logAdminActivity('Updated product prices', 'Product: '.$product->name.' · Unit Price: '.format_peso($oldUnitPrice).' → '.format_peso($newUnitPrice).' · Selling Price: '.format_peso($oldSellingPrice).' → '.format_peso($newSellingPrice));
        }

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

        $change = (int) $validated['qty_change'];
        $this->logAdminActivity('Adjusted stock', 'Product: '.$product->name.' · Stock: '.$before.' → '.$after.' · Change: '.($change > 0 ? '+' : '').$change);

        return back()->with('success', 'Stock adjusted successfully.');
    }

    public function archive(Product $product)
    {
        $product->update(['archived' => true]);

        return back()->with('success', 'Product archived.');
    }

    public function restore(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'restore')
                ->with('restore_product_id', $product->id);
        }

        $stockBefore = (int) $product->stock;
        $stockAfter = (int) $validator->validated()['stock'];

        DB::transaction(function () use ($product, $stockBefore, $stockAfter): void {
            $product->update([
                'archived' => false,
                'stock' => $stockAfter,
            ]);

            if ($stockBefore !== $stockAfter) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'type' => 'adjustment',
                    'qty_change' => $stockAfter - $stockBefore,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'note' => 'Stock set during product restore',
                    'user_id' => Auth::id(),
                ]);
            }
        });

        $this->logAdminActivity('Restored product', 'Product: '.$product->name.' · Stock: '.$stockBefore.' → '.$stockAfter);

        return redirect()->route('inventory.index', ['tab' => 'active'])->with('success', 'Product restored with updated stock.');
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
        $this->logAdminActivity('Added category', 'Category: '.$name);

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
        $oldName = $category->name;
        if (Category::whereRaw('LOWER(name) = ?', [strtolower($name)])->where('id', '!=', $category->id)->exists()) {
            return redirect()->route('inventory.index')->withErrors(['name' => 'A category with this name already exists.'])->withInput()->with('modal', 'categories')->with('category_modal_context', 'rename');
        }

        $category->update(['name' => $name]);
        if ($oldName !== $name) {
            $this->logAdminActivity('Renamed category', 'Category: '.$oldName.' → '.$name);
        }

        return redirect()->route('inventory.index')->with('success', 'Category renamed successfully.');
    }

    private function productIdPrefix(string $categoryName): string
    {
        $letters = preg_replace('/[^A-Za-z]/', '', $categoryName);
        $prefix = strtoupper(substr($letters, 0, 3));

        return $prefix !== '' ? $prefix : 'PRD';
    }

    private function logAdminActivity(string $action, string $details): void
    {
        $user = Auth::user();
        if (! $user || ! $user->isAdmin()) {
            return;
        }

        AuditLog::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'role' => 'admin',
            'action' => $action,
            'details' => $details,
        ]);
    }

    private function nextProductIdForCategory(Category $category): string
    {
        $prefix = $this->productIdPrefix($category->name);
        $sequence = Product::query()->pluck('sku')->reduce(function (int $maximum, string $sku) use ($prefix): int {
            [$skuPrefix, $skuSequence] = array_pad(explode('-', $sku, 2), 2, '');

            return $skuPrefix === $prefix && ctype_digit($skuSequence)
                ? max($maximum, (int) $skuSequence)
                : $maximum;
        }, 0) + 1;

        do {
            $productId = $prefix.'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (Product::where('sku', $productId)->exists());

        return $productId;
    }
}
