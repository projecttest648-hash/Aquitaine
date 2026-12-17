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
        if (! $request->user()->canViewStoreReports()) {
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

        $categories = Category::active()->withCount(['products as active_products_count' => fn ($query) => $query->where('archived', false)->where(function ($query) {
            $query->whereNull('expires_at')->orWhereDate('expires_at', '>=', today()->toDateString());
        })])->orderBy('name')->get();
        $filterCategories = $tab === 'archived' ? Category::orderBy('name')->get() : $categories;
        $archivedCategories = $isAdmin ? Category::archived()->withCount('products')->orderBy('name')->get() : collect();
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
        $archivedCategoryCount = $archivedCategories->count();

        return view('inventory.index', compact('products', 'categories', 'filterCategories', 'archivedProducts', 'archivedCategories', 'categoryProductIds', 'activeCount', 'archivedCount', 'archivedCategoryCount', 'isAdmin', 'tab', 'search', 'categoryFilter', 'stockFilter'));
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
            'category_id' => ['required', Rule::exists('categories', 'id')->where('archived', false)],
            'volume_amount' => ['nullable', 'numeric', 'gt:0', 'required_with:volume_unit'],
            'volume_unit' => ['nullable', Rule::in(['mL', 'L', 'gram', 'mg']), 'required_with:volume_amount'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'price' => ['required', 'numeric', 'min:0', 'gte:unit_price'],
            'stock' => ['required', 'integer', 'min:0'],
            'reorder_point' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'no_expiration_date' => ['sometimes', 'accepted'],
            'expires_at' => ['required_unless:no_expiration_date,1', 'nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
        ], [
            'price.gte' => 'Selling Price cannot be lower than Unit Price.',
            'expires_at.required_unless' => 'Enter an expiration date or select No expiration date.',
            'expires_at.after_or_equal' => 'Expiration date must be today or later.',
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
        $validated['cost_price'] = $validated['unit_price'];
        $validated['expires_at'] = $request->boolean('no_expiration_date') ? null : $validated['expires_at'];
        unset($validated['price'], $validated['no_expiration_date']);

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
            'reorder_point' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'no_expiration_date' => ['sometimes', 'accepted'],
            'expires_at' => ['required_unless:no_expiration_date,1', 'nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
        ], [
            'price.gte' => 'Selling Price cannot be lower than Unit Price.',
            'expires_at.required_unless' => 'Enter an expiration date or select No expiration date.',
            'expires_at.after_or_equal' => 'Expiration date must be today or later.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('inventory.index')
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'edit')
                ->with('edit_product_id', $product->id);
        }

        $validated = $validator->validated();
        $oldReorderPoint = (int) $product->reorder_point;
        $oldUnitPrice = (int) $product->unit_price;
        $oldSellingPrice = (int) $product->selling_price;
        $oldExpirationDate = $product->expires_at?->format('Y-m-d');
        $newUnitPrice = (int) round((float) $validated['unit_price'] * 100);
        $newSellingPrice = (int) round((float) $validated['price'] * 100);
        $newExpirationDate = $request->boolean('no_expiration_date') ? null : $validated['expires_at'];
        $product->update([
            'unit_price' => $newUnitPrice,
            'cost_price' => $newUnitPrice,
            'selling_price' => $newSellingPrice,
            'reorder_point' => $validated['reorder_point'],
            'expires_at' => $newExpirationDate,
        ]);

        $updatedDetails = [];
        if ($oldReorderPoint !== (int) $validated['reorder_point']) {
            $updatedDetails[] = 'Reorder Point: '.$oldReorderPoint.' → '.$validated['reorder_point'];
        }
        if ($oldUnitPrice !== $newUnitPrice || $oldSellingPrice !== $newSellingPrice) {
            $updatedDetails[] = 'Unit Price: '.format_peso($oldUnitPrice).' → '.format_peso($newUnitPrice);
            $updatedDetails[] = 'Selling Price: '.format_peso($oldSellingPrice).' → '.format_peso($newSellingPrice);
        }

        if ($oldExpirationDate !== $newExpirationDate) {
            $updatedDetails[] = 'Expiration Date: '.($oldExpirationDate ?? 'None').' → '.($newExpirationDate ?? 'None');
        }
        if ($updatedDetails !== []) {
            $pricesChanged = $oldUnitPrice !== $newUnitPrice || $oldSellingPrice !== $newSellingPrice;
            $this->logAdminActivity($pricesChanged ? 'Updated product prices' : 'Updated product expiration', 'Product: '.$product->name.' · '.implode(' · ', $updatedDetails));
        }

        return redirect()->route('inventory.index')->with('success', 'Product updated successfully.');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $before = (int) $product->stock;
        $after = (int) $validated['stock'];
        $change = $after - $before;

        if ($change === 0) {
            return back()->with('success', 'Stock quantity is already set to '.$after.'.');
        }

        DB::transaction(function () use ($product, $validated, $before, $after) {
            $product->update(['stock' => $after]);
            StockMovement::create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'type' => 'adjustment',
                'qty_change' => $after - $before,
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => $validated['note'] ?? null,
                'user_id' => Auth::id(),
            ]);
        });

        $this->logAdminActivity('Adjusted stock', 'Product: '.$product->name.' · Stock: '.$before.' → '.$after.' · Change: '.($change > 0 ? '+' : '').$change);

        return back()->with('success', 'Stock adjusted successfully.');
    }

    public function archive(Product $product)
    {
        $product->update(['archived' => true]);
        $this->logAdminActivity('Archived product', 'Product: '.$product->name.' · Product ID: '.$product->sku.' · Stock: '.$product->stock.' · Expiration: '.($product->expires_at?->format('M d, Y') ?? 'None'));

        return back()->with('success', 'Product archived.');
    }

    public function restore(Request $request, Product $product)
    {
        if ($product->category_archived) {
            return back()->withErrors(['product' => 'Restore this product by restoring its archived category first.']);
        }

        $isExpired = $product->expires_at !== null && $product->expires_at->toDateString() < today()->toDateString();
        $validator = Validator::make($request->all(), [
            'stock' => ['required', 'integer', 'min:0'],
            'expires_at' => [$isExpired ? 'required' : 'nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'restore')
                ->with('restore_product_id', $product->id);
        }

        $stockBefore = (int) $product->stock;
        $validated = $validator->validated();
        $stockAfter = (int) $validated['stock'];
        $expiresAt = $validated['expires_at'] ?? $product->expires_at?->toDateString();

        DB::transaction(function () use ($product, $stockBefore, $stockAfter, $expiresAt): void {
            $product->update([
                'archived' => false,
                'stock' => $stockAfter,
                'expires_at' => $expiresAt,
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

        $this->logAdminActivity('Restored product', 'Product: '.$product->name.' · Stock: '.$stockBefore.' → '.$stockAfter.' · Expiration: '.($product->expires_at?->format('M d, Y') ?? 'None'));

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
            return redirect()->route('inventory.index')->withErrors($validator)->withInput()->with('modal', 'rename_category');
        }

        $name = trim($validator->validated()['name']);
        $oldName = $category->name;
        if (Category::whereRaw('LOWER(name) = ?', [strtolower($name)])->where('id', '!=', $category->id)->exists()) {
            return redirect()->route('inventory.index')->withErrors(['name' => 'A category with this name already exists.'])->withInput()->with('modal', 'rename_category');
        }

        $category->update(['name' => $name]);
        if ($oldName !== $name) {
            $this->logAdminActivity('Renamed category', 'Category: '.$oldName.' → '.$name);
        }

        return redirect()->route('inventory.index')->with('success', 'Category renamed successfully.');
    }

    public function destroyCategory(Category $category)
    {
        $name = $category->name;
        DB::transaction(function () use ($category): void {
            $category->products()->where('archived', false)->update([
                'archived' => true,
                'category_archived' => true,
            ]);
            $category->update(['archived' => true]);
        });
        $productCount = $category->products()->where('category_archived', true)->count();
        $this->logAdminActivity('Archived category', 'Category: '.$name.' · Products moved to archive: '.$productCount);

        return redirect()->route('inventory.index')->with('success', 'Category deleted and moved to Category Archive with its active products.');
    }

    public function restoreCategory(Category $category)
    {
        abort_unless($category->archived, 404);

        DB::transaction(function () use ($category): void {
            $category->update(['archived' => false]);
            $category->products()->where('category_archived', true)->update([
                'archived' => false,
                'category_archived' => false,
            ]);
        });
        $this->logAdminActivity('Restored category', 'Category: '.$category->name.' · Products restored with previous stock');

        return redirect()->route('inventory.index')->with('success', 'Category and its products were restored with their previous stock.');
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
