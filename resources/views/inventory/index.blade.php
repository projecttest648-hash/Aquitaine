@extends('layouts.app')

@section('title', 'Inventory')
@section('page-title', 'Inventory')

@section('content')
<div class="page-head">
    <div class="tabs">
        <a href="{{ route('inventory.index', ['tab' => 'active']) }}" class="tab {{ $tab === 'active' ? 'active' : '' }}">
            Product <span class="count">{{ $activeCount }}</span>
        </a>
    </div>

    @if(auth()->user()?->isAdmin())
        <div class="page-actions inventory-page-actions">
            <button type="button" class="btn btn-outline" onclick="openModal('categoriesModal')">+ Category</button>
            <button type="button" class="btn btn-outline" onclick="openModal('archivedProductsModal')">Archive <span class="count">{{ $archivedCount }}</span></button>
            <button type="button" class="btn btn-primary" onclick="openAddProduct()">+ Add Product</button>
        </div>
    @endif
</div>

<div class="card mb-4">
    <form method="GET" action="{{ route('inventory.index') }}" class="filter-card" id="inventoryFilterForm">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="filter-field">
            <label for="search">Search</label>
            <input type="search" id="search" name="search" class="form-control"
                   placeholder="Search by name or product ID..." value="{{ $search }}">
        </div>
        <div class="filter-field" style="flex:0 1 200px;">
            <label for="category">Category</label>
            <select id="category" name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) $categoryFilter === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field" style="flex:0 1 180px;">
            <label for="stock">Stock Status</label>
            <select id="stock" name="stock" class="form-select">
                <option value="">All</option>
                <option value="in" {{ $stockFilter === 'in' ? 'selected' : '' }}>In Stock</option>
                <option value="low" {{ $stockFilter === 'low' ? 'selected' : '' }}>Low Stock</option>
                <option value="out" {{ $stockFilter === 'out' ? 'selected' : '' }}>Out of Stock</option>
            </select>
        </div>
        <div class="filter-actions">
            @if($search || $categoryFilter || $stockFilter)
                <a href="{{ route('inventory.index', ['tab' => $tab]) }}" class="icon-btn" title="Clear filters" aria-label="Clear filters">&#10005;</a>
            @endif
            <button type="submit" class="btn btn-black">Search</button>
        </div>
    </form>
</div>

<div class="card mb-0">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Product Details</th>
                    <th>Category</th>
                    <th class="num">Unit Price</th>
                    <th class="num">Selling Price</th>
                    <th class="num">Stock</th>
                    <th>Status</th>
                    @if($isAdmin)
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <span class="cell-main">{{ $product->name }}</span>
                        </td>
                        <td>{{ $product->category->name ?? '—' }}</td>
                        <td class="num">{{ format_peso($product->unit_price) }}</td>
                        <td class="num">{{ format_peso($product->selling_price) }}</td>
                        <td class="num">{{ number_format($product->stock) }}</td>
                        <td>
                            @if($product->stock <= 0)
                                <span class="pill pill-red">OUT OF STOCK</span>
                            @elseif($product->stock <= $product->reorder_point)
                                <span class="pill pill-amber">LOW STOCK</span>
                            @else
                                <span class="pill pill-green">IN STOCK</span>
                            @endif
                        </td>
                        @if($isAdmin)
                            <td>
                                                                <div class="action-group">
                                    @if($tab === 'archived')
                                        <button type="button" class="icon-btn" title="Restore" aria-label="Restore {{ $product->name }}" data-restore-id="{{ $product->id }}" data-restore-name="{{ $product->name }}" data-restore-stock="{{ $product->stock }}" onclick="openRestoreProduct({{ $product->id }}, @js($product->name), {{ $product->stock }})">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                        </button>
                                    @else
                                        <button type="button" class="icon-btn" title="Adjust Stock" aria-label="Adjust stock"
                                                data-adjust-id="{{ $product->id }}"
                                                data-adjust-name="{{ $product->name }}"
                                                data-adjust-stock="{{ $product->stock }}"
                                                onclick="openAdjustStock({{ $product->id }}, @js($product->name), {{ $product->stock }})">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 10h6"/><path d="m5 7-3 3 3 3"/><path d="M22 14h-6"/><path d="m19 11 3 3-3 3"/><path d="M8 4h8v4H8z"/><path d="M8 16h8v4H8z"/></svg>
                                        </button>
                                        <button type="button" class="icon-btn" title="Edit" aria-label="Edit"
                                                data-id="{{ $product->id }}"
                                                data-name="{{ e($product->name) }}"
                                                data-sku="{{ e($product->sku) }}"
                                                data-category="{{ $product->category_id }}"
                                                data-unit-price="{{ number_format($product->unit_price / 100, 2, '.', '') }}"
                                                data-price="{{ number_format($product->selling_price / 100, 2, '.', '') }}"
                                                data-cost="{{ $product->cost_price !== null ? number_format($product->cost_price / 100, 2, '.', '') : '' }}"
                                                data-stock="{{ $product->stock }}"
                                                data-reorder="{{ $product->reorder_point }}"
                                                onclick="openEditProduct(this)">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/><path d="m15 5 4 4"/></svg>
                                        </button>
                                        <button type="button" class="icon-btn" title="Archive" aria-label="Archive {{ $product->name }}" onclick="openArchiveConfirm({{ $product->id }}, @js($product->name))">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="{{ $isAdmin ? 7 : 6 }}">
                            {{ $tab === 'archived' ? 'No archived products.' : 'No products found.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('components.pagination', ['paginator' => $products])
</div>

{{-- Manage Categories modal --}}
<div class="modal-backdrop" id="categoriesModal" role="dialog" aria-modal="true" aria-labelledby="categoriesModalTitle">
    <div class="modal modal-wide">
        <button type="button" class="close-x" onclick="closeModal('categoriesModal')" aria-label="Close">&times;</button>
        <h2 id="categoriesModalTitle">Manage Categories</h2>
        <p class="modal-sub">Add or rename product categories. Categories in use cannot be deleted.</p>

        @if($errors->any() && (old('form_context') === 'category_create' || old('form_context') === 'category_rename'))
            <div class="alert-box"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('inventory.categories.store') }}" class="mb-4">
            @csrf
            <input type="hidden" name="form_context" value="category_create">
            <div style="display:flex;gap:10px;align-items:flex-start;">
                <div style="flex:1;">
                    <label for="new_category_name" class="sr-only">New category name</label>
                    <input type="text" id="new_category_name" name="name" class="form-control" placeholder="New category name" value="{{ old('form_context') === 'category_create' ? old('name') : '' }}" required maxlength="100">
                </div>
                <button type="submit" class="btn btn-primary" style="flex-shrink:0;">Add Category</button>
            </div>
        </form>

        <div class="muted" style="font-size:12px;font-weight:600;letter-spacing:.05em;text-transform:uppercase;margin-bottom:10px;">Existing Categories</div>
        @if($categories->count() > 0)
            <ul class="list-plain" style="max-height:320px;overflow-y:auto;padding-right:4px;">
                @foreach($categories as $category)
                    <li style="padding:8px 0;">
                        <form method="POST" action="{{ route('inventory.categories.update', $category) }}" style="display:flex;gap:10px;flex:1;align-items:center;margin:0;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="form_context" value="category_rename">
                            <input type="hidden" name="category_id" value="{{ $category->id }}">
                            <input type="text" name="name" class="form-control" value="{{ old('form_context') === 'category_rename' && (string)old('category_id') === (string)$category->id ? old('name') : $category->name }}" required maxlength="100" aria-label="Category name">
                            <button type="submit" class="btn btn-outline btn-sm" style="flex-shrink:0;">Save</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="muted mb-0">No categories yet.</p>
        @endif

        <div class="modal-actions">
            <button type="button" class="btn btn-outline" onclick="closeModal('categoriesModal')">Close</button>
        </div>
    </div>
</div>

{{-- Add Product modal --}}
<div class="modal-backdrop" id="addProductModal" role="dialog" aria-modal="true" aria-labelledby="addProductTitle">
    <div class="modal modal-wide">
        <button type="button" class="close-x" onclick="closeModal('addProductModal')" aria-label="Close">&times;</button>
        <h2 id="addProductTitle">Add Product</h2>
        <p class="modal-sub">Create a new product in your inventory.</p>

        @if($errors->any() && old('form_context') === 'add')
            <div class="alert-box"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('inventory.store') }}" id="addProductForm">
            @csrf
            <input type="hidden" name="form_context" value="add">
            <div class="form-group">
                <label for="add_product_id">Product ID</label>
                <input type="text" id="add_product_id" class="form-control" value="Select a category" disabled>
                <div class="hint">This ID is generated from the selected category.</div>
            </div>
            <div class="form-group">
                <label for="add_name">Product Name *</label>
                <input type="text" id="add_name" name="name" class="form-control" value="{{ old('form_context') === 'add' ? old('name') : '' }}" required maxlength="255" placeholder="e.g. Bottled Water 500ml">
            </div>
            <div class="form-group">
                <label for="add_category_id">Category *</label>
                <select id="add_category_id" name="category_id" class="form-select" required>
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" data-prefix="{{ $categoryProductIds[$category->id]['prefix'] }}" data-next-sequence="{{ $categoryProductIds[$category->id]['next_sequence'] }}" {{ old('form_context') === 'add' && (string)old('category_id') === (string)$category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="add_unit_price">Unit Price (₱) *</label>
                    <input type="number" id="add_unit_price" name="unit_price" class="form-control" value="{{ old('form_context') === 'add' ? old('unit_price') : '' }}" required min="0" step="0.01" placeholder="0.00">
                </div>
                <div class="form-group">
                    <label for="add_price">Selling Price (₱) *</label>
                    <input type="number" id="add_price" name="price" class="form-control" value="{{ old('form_context') === 'add' ? old('price') : '' }}" required min="0" step="0.01" placeholder="0.00">
                </div>
            </div>
            <div class="form-group">
                <label for="add_stock">Stock Quantity *</label>
                <input type="number" id="add_stock" name="stock" class="form-control" value="{{ old('form_context') === 'add' ? old('stock', 0) : 0 }}" required min="0" step="1">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('addProductModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Product modal --}}
<div class="modal-backdrop" id="editProductModal" role="dialog" aria-modal="true" aria-labelledby="editProductTitle">
    <div class="modal modal-wide">
        <button type="button" class="close-x" onclick="closeModal('editProductModal')" aria-label="Close">&times;</button>
        <h2 id="editProductTitle">Edit Product</h2>
        <p class="modal-sub">Update product details and inventory settings.</p>

        @if($errors->any() && old('form_context') === 'edit')
            <div class="alert-box"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" id="editProductForm" action="">
            @csrf
            @method('PUT')
            <input type="hidden" name="form_context" value="edit">
            <input type="hidden" name="product_id" id="edit_product_id" value="{{ old('form_context') === 'edit' ? old('product_id') : '' }}">
            <div class="form-group">
                <label for="edit_product_id_preview">Product ID</label>
                <input type="text" id="edit_product_id_preview" class="form-control" value="" disabled>
                <div class="hint">The ID follows the selected category.</div>
            </div>
            <div class="form-group">
                <label for="edit_name">Product Name *</label>
                <input type="text" id="edit_name" class="form-control" value="" readonly>
            </div>
            <div class="form-group">
                <label for="edit_category_id">Category *</label>
                <select id="edit_category_id" class="form-select" disabled>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" data-prefix="{{ $categoryProductIds[$category->id]['prefix'] }}" data-next-sequence="{{ $categoryProductIds[$category->id]['next_sequence'] }}" {{ old('form_context') === 'edit' && (string)old('category_id') === (string)$category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="edit_unit_price">Unit Price (₱) *</label>
                    <input type="number" id="edit_unit_price" name="unit_price" class="form-control" value="" required min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label for="edit_price">Selling Price (₱) *</label>
                    <input type="number" id="edit_price" name="price" class="form-control" value="{{ old('form_context') === 'edit' ? old('price') : '' }}" required min="0" step="0.01">
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('editProductModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- Archived products modal --}}
<div class="modal-backdrop" id="archivedProductsModal" role="dialog" aria-modal="true" aria-labelledby="archivedProductsTitle" onclick="if(event.target === this) closeModal('archivedProductsModal')">
    <section class="modal modal-wide archived-products-modal">
        <button type="button" class="close-x" onclick="closeModal('archivedProductsModal')" aria-label="Close">&times;</button>
        <h2 id="archivedProductsTitle">Archived Products</h2>
        <p class="modal-sub">Restore a product and set its stock quantity.</p>
        @if($archivedProducts->isNotEmpty())
            <div class="table-wrap archived-products-table">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th class="num">Current Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archivedProducts as $archivedProduct)
                            <tr>
                                <td><strong>{{ $archivedProduct->name }}</strong></td>
                                <td>{{ $archivedProduct->category?->name ?? '—' }}</td>
                                <td class="num">{{ number_format($archivedProduct->stock) }}</td>
                                <td>
                                    <button type="button" class="btn btn-outline btn-sm" data-restore-id="{{ $archivedProduct->id }}" data-restore-name="{{ $archivedProduct->name }}" data-restore-stock="{{ $archivedProduct->stock }}" onclick="openRestoreProduct({{ $archivedProduct->id }}, @js($archivedProduct->name), {{ $archivedProduct->stock }})">Restore</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="muted mb-0">There are no archived products.</p>
        @endif
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" onclick="closeModal('archivedProductsModal')">Close</button>
        </div>
    </section>
</div>

{{-- Archive confirmation modal --}}
<div class="modal-backdrop" id="archiveConfirmModal" role="dialog" aria-modal="true" aria-labelledby="archiveConfirmTitle" onclick="if(event.target === this) closeModal('archiveConfirmModal')">
    <section class="modal archive-confirm-modal">
        <div class="archive-confirm-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/></svg>
        </div>
        <button type="button" class="close-x" onclick="closeModal('archiveConfirmModal')" aria-label="Close">&times;</button>
        <h2 id="archiveConfirmTitle">Archive this product?</h2>
        <p class="modal-sub">The product will be moved to Archived. You can restore it later.</p>
        <div class="archive-product-name" id="archiveProductName"></div>
        <form method="POST" id="archiveProductForm" action="">
            @csrf
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('archiveConfirmModal')">Cancel</button>
                <button type="submit" class="btn btn-danger">Archive Product</button>
            </div>
        </form>
    </section>
</div>

{{-- Restore stock modal --}}
<div class="modal-backdrop" id="restoreProductModal" role="dialog" aria-modal="true" aria-labelledby="restoreProductTitle" onclick="if(event.target === this) closeModal('restoreProductModal')">
    <section class="modal">
        <button type="button" class="close-x" onclick="closeModal('restoreProductModal')" aria-label="Close">&times;</button>
        <h2 id="restoreProductTitle">Restore Product</h2>
        <p class="modal-sub">Set the stock quantity to put back into inventory for <strong id="restoreProductName"></strong>.</p>
        @if(session('modal') === 'restore' && $errors->any())
            <div class="alert-box"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" id="restoreProductForm" action="">
            @csrf
            <div class="form-group">
                <label for="restoreCurrentStock">Current archived stock</label>
                <input type="number" id="restoreCurrentStock" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label for="restoreStock">Stock quantity after restore</label>
                <input type="number" id="restoreStock" name="stock" class="form-control" required min="0" step="1" value="{{ session('modal') === 'restore' ? old('stock') : '' }}">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('restoreProductModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Restore Product</button>
            </div>
        </form>
    </section>
</div>

{{-- Adjust Stock modal --}}
<div class="modal-backdrop" id="adjustStockModal" role="dialog" aria-modal="true" aria-labelledby="adjustStockTitle">
    <div class="modal">
        <button type="button" class="close-x" onclick="closeModal('adjustStockModal')" aria-label="Close">&times;</button>
        <h2 id="adjustStockTitle">Adjust Stock</h2>
        <p class="modal-sub"><span id="adjustProductName"></span></p>
        <form method="POST" id="adjustStockForm" action="">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="adjustCurrentStock">Current Stock</label>
                    <input type="number" id="adjustCurrentStock" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="adjustQty">Quantity Change</label>
                    <input type="number" id="adjustQty" name="qty_change" class="form-control" required step="1" placeholder="e.g. 10 or -5">
                </div>
            </div>
            <div class="hint" style="margin-top:-8px;margin-bottom:14px;">Enter how many units to add or remove. Use a positive number to add, or a negative number to remove.</div>
            <div class="form-group">
                <label for="adjustNote">Note / Reason</label>
                <input type="text" id="adjustNote" name="note" class="form-control" placeholder="e.g. Delivery received" maxlength="255">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('adjustStockModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Adjustment</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) { var el = document.getElementById(id); if (el) el.classList.add('open'); }
function closeModal(id) { var el = document.getElementById(id); if (el) el.classList.remove('open'); }

document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) backdrop.classList.remove('open');
    });
});

function openAddProduct() {
    var form = document.getElementById('addProductForm');
    if (form && '{{ old('form_context') }}' !== 'add') form.reset();
    updateGeneratedProductId();
    validateSellingPrice(document.getElementById('add_unit_price'), document.getElementById('add_price'));
    openModal('addProductModal');
}

function updateGeneratedProductId() {
    var categorySelect = document.getElementById('add_category_id');
    var productIdInput = document.getElementById('add_product_id');
    var selectedCategory = categorySelect.options[categorySelect.selectedIndex];

    if (!selectedCategory || !selectedCategory.value) {
        productIdInput.value = 'Select a category';
        return;
    }

    var prefix = selectedCategory.dataset.prefix;
    var sequence = selectedCategory.dataset.nextSequence;
    productIdInput.value = prefix + '-' + String(sequence).padStart(4, '0');
}

document.getElementById('add_category_id').addEventListener('change', updateGeneratedProductId);
updateGeneratedProductId();

function updateGeneratedEditProductId() {
    var categorySelect = document.getElementById('edit_category_id');
    var productIdInput = document.getElementById('edit_product_id_preview');
    var selectedCategory = categorySelect.options[categorySelect.selectedIndex];

    if (!selectedCategory) {
        productIdInput.value = '';
        return;
    }

    if (categorySelect.value === categorySelect.dataset.originalCategory && productIdInput.dataset.currentId) {
        productIdInput.value = productIdInput.dataset.currentId;
        return;
    }

    productIdInput.value = selectedCategory.dataset.prefix + '-' + String(selectedCategory.dataset.nextSequence).padStart(4, '0');
}

document.getElementById('edit_category_id').addEventListener('change', updateGeneratedEditProductId);

function validateSellingPrice(unitPriceInput, sellingPriceInput) {
    var unitPrice = parseFloat(unitPriceInput.value);
    var sellingPrice = parseFloat(sellingPriceInput.value);
    sellingPriceInput.min = unitPriceInput.value || '0';
    sellingPriceInput.setCustomValidity(
        Number.isFinite(unitPrice) && Number.isFinite(sellingPrice) && sellingPrice < unitPrice
            ? 'Selling Price cannot be lower than Unit Price.'
            : ''
    );
}

[['add_unit_price', 'add_price'], ['edit_unit_price', 'edit_price']].forEach(function (fieldIds) {
    var unitPriceInput = document.getElementById(fieldIds[0]);
    var sellingPriceInput = document.getElementById(fieldIds[1]);
    [unitPriceInput, sellingPriceInput].forEach(function (input) {
        input.addEventListener('input', function () {
            validateSellingPrice(unitPriceInput, sellingPriceInput);
        });
    });
});
validateSellingPrice(document.getElementById('add_unit_price'), document.getElementById('add_price'));
validateSellingPrice(document.getElementById('edit_unit_price'), document.getElementById('edit_price'));

function openEditProduct(btn) {
    var d = btn.dataset;
    document.getElementById('editProductTitle').textContent = 'Edit Product · ' + d.name;
    document.getElementById('editProductForm').action = "{{ route('inventory.update', ['product' => '__ID__']) }}".replace('__ID__', d.id);
    document.getElementById('edit_product_id').value = d.id;
    document.getElementById('edit_name').value = d.name || '';
    var categorySelect = document.getElementById('edit_category_id');
    categorySelect.value = d.category || '';
    categorySelect.dataset.originalCategory = d.category || '';
    document.getElementById('edit_product_id_preview').dataset.currentId = d.sku || '';
    document.getElementById('edit_unit_price').value = d.unitPrice || '';
    document.getElementById('edit_price').value = d.price || '';
    updateGeneratedEditProductId();
    validateSellingPrice(document.getElementById('edit_unit_price'), document.getElementById('edit_price'));
    openModal('editProductModal');
}

function openArchiveConfirm(productId, productName) {
    document.getElementById('archiveProductName').textContent = productName;
    document.getElementById('archiveProductForm').action = "{{ route('inventory.archive', ['product' => '__ID__']) }}".replace('__ID__', productId);
    openModal('archiveConfirmModal');
}

function openRestoreProduct(productId, productName, currentStock) {
    document.getElementById('restoreProductName').textContent = productName;
    document.getElementById('restoreCurrentStock').value = currentStock;
    document.getElementById('restoreStock').value = currentStock;
    document.getElementById('restoreProductForm').action = "{{ route('inventory.restore', ['product' => '__ID__']) }}".replace('__ID__', productId);
    openModal('restoreProductModal');
}

function openAdjustStock(productId, productName, currentStock) {
    document.getElementById('adjustProductName').textContent = productName;
    document.getElementById('adjustCurrentStock').value = currentStock;
    document.getElementById('adjustStockForm').action = "{{ route('inventory.adjust-stock', ['product' => '__ID__']) }}".replace('__ID__', productId);
    document.getElementById('adjustQty').value = '';
    document.getElementById('adjustNote').value = '';
    openModal('adjustStockModal');
}

var inventoryFilterForm = document.getElementById('inventoryFilterForm');
if (inventoryFilterForm) {
    var inventorySearchInput = document.getElementById('search');
    var inventoryFilterTimer;

    if (inventorySearchInput) {
        inventorySearchInput.addEventListener('input', function () {
            window.clearTimeout(inventoryFilterTimer);
            inventoryFilterTimer = window.setTimeout(function () {
                inventoryFilterForm.requestSubmit();
            }, 300);
        });
    }

    ['category', 'stock'].forEach(function (filterId) {
        var filter = document.getElementById(filterId);
        if (filter) {
            filter.addEventListener('change', function () {
                inventoryFilterForm.requestSubmit();
            });
        }
    });
}

(function () {
    var modal = @json(session('modal'));
    var ctx = @json(old('form_context'));
    var editId = @json(session('edit_product_id'));
    var restoreId = @json(session('restore_product_id'));

    if (modal === 'add' || ctx === 'add') {
        openModal('addProductModal');
    }
    if (modal === 'edit' || ctx === 'edit') {
        var id = editId || @json(old('product_id'));
        if (id) {
            var editButton = document.querySelector('[data-id="' + id + '"]');
            if (editButton) {
                openEditProduct(editButton);
                document.getElementById('edit_price').value = @json(old('price')) || editButton.dataset.price;
                validateSellingPrice(document.getElementById('edit_unit_price'), document.getElementById('edit_price'));
            }
        }
        openModal('editProductModal');
    }
    if (modal === 'categories' || ctx === 'category_create' || ctx === 'category_rename') {
        openModal('categoriesModal');
    }
    if (modal === 'restore' && restoreId) {
        var restoreButton = document.querySelector('[data-restore-id="' + restoreId + '"]');
        if (restoreButton) {
            openRestoreProduct(restoreId, restoreButton.dataset.restoreName, restoreButton.dataset.restoreStock);
            document.getElementById('restoreStock').value = @json(old('stock')) || restoreButton.dataset.restoreStock;
        }
    }
    if (@json(request('open')) === 'add') { openAddProduct(); }
    if (@json(request('edit'))) {
        var btn = document.querySelector('[data-id="' + @json(request('edit')) + '"]');
        if (btn) openEditProduct(btn);
    }
    if (@json(request('adjust'))) {
        var adjustButton = document.querySelector('[data-adjust-id="' + @json(request('adjust')) + '"]');
        if (adjustButton) {
            openAdjustStock(adjustButton.dataset.adjustId, adjustButton.dataset.adjustName, adjustButton.dataset.adjustStock);
        }
    }
})();
</script>
@endpush
