@extends('layouts.app')

@section('title', 'Inventory')
@section('page-title', 'Inventory')

@section('content')
<div class="page-head">
    <div class="tabs">
        <a href="{{ route('inventory.index', ['tab' => 'active']) }}" class="tab {{ $tab === 'active' ? 'active' : '' }}">
            Product <span class="count">{{ $activeCount }}</span>
        </a>
        @if(auth()->user()->isOwner())
            <a href="{{ route('inventory.index', ['tab' => 'archived']) }}" class="tab {{ $tab === 'archived' ? 'active' : '' }}">
                Product Archive <span class="count">{{ $archivedCount }}</span>
            </a>
        @endif
    </div>

    @if(auth()->user()?->isAdmin())
        <div class="page-actions inventory-page-actions">
            <button type="button" class="btn btn-outline" onclick="openModal('categoriesModal')">+ Category</button>
            <button type="button" class="btn btn-outline" onclick="openModal('archivedProductsModal')">Product Archive <span class="count">{{ $archivedCount }}</span></button>
            <button type="button" class="btn btn-outline" onclick="openModal('archivedCategoriesModal')">Category Archive <span class="count">{{ $archivedCategoryCount }}</span></button>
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
                @foreach($filterCategories as $category)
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
                    @if($isAdmin)
                        <th><input type="checkbox" class="inventory-select-all" aria-label="Select all products on this page"></th>
                    @endif
                    <th>Product Details</th>
                    <th>Category</th>
                    <th>Volume</th>
                    <th>Expiration Date</th>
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
                        @if($isAdmin)
                            <td><input type="checkbox" class="inventory-row-select" value="{{ $product->id }}" aria-label="Select {{ $product->name }}"></td>
                        @endif
                        <td>
                            <span class="cell-main">{{ $product->name }}</span>
                        </td>
                        <td>{{ $product->category->name ?? '—' }}</td>
                        <td>{{ $product->volume_amount !== null && $product->volume_unit ? rtrim(rtrim(number_format((float) $product->volume_amount, 2, '.', ''), '0'), '.').' '.$product->volume_unit : '-' }}</td>
                        <td>{{ $product->expires_at?->format('M d, Y') ?? '—' }}</td>
                        <td class="num">{{ format_peso($product->unit_price) }}</td>
                        <td class="num">{{ format_peso($product->selling_price) }}</td>
                        <td class="num">{{ number_format($product->stock) }}</td>
                        <td>
                            @if($tab === 'archived' && $product->expires_at && $product->expires_at->toDateString() < today()->toDateString())
                                <span class="pill pill-red">EXPIRED</span>
                            @elseif($tab === 'archived')
                                <span class="pill pill-amber">ARCHIVED</span>
                            @elseif($product->stock <= 0)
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
                                        @if($product->category_archived)
                                            <button type="button" class="icon-btn" title="Restore from Category Archive" aria-label="Restore {{ $product->name }} with its category" onclick="openModal('archivedCategoriesModal')">
                                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                            </button>
                                        @else
                                            <button type="button" class="icon-btn" title="Restore" aria-label="Restore {{ $product->name }}" data-restore-id="{{ $product->id }}" data-restore-name="{{ $product->name }}" data-restore-stock="{{ $product->stock }}" data-restore-expires-at="{{ $product->expires_at?->format('Y-m-d') ?? '' }}" data-restore-expired="{{ $product->expires_at && $product->expires_at->toDateString() < today()->toDateString() ? 'true' : 'false' }}" onclick="openRestoreProduct({{ $product->id }}, @js($product->name), {{ $product->stock }}, this.dataset.restoreExpiresAt, this.dataset.restoreExpired === 'true')">
                                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                            </button>
                                        @endif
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
                                                data-expires-at="{{ $product->expires_at?->format('Y-m-d') ?? '' }}"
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
                        <td colspan="{{ $isAdmin ? 10 : 8 }}">
                            {{ $tab === 'archived' ? 'No archived products.' : 'No products found.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($isAdmin)
        <p id="inventorySelectedCount" class="info-line" aria-live="polite" hidden></p>
    @endif
    @include('components.pagination', ['paginator' => $products])
</div>

{{-- Manage Categories modal --}}
<div class="modal-backdrop" id="categoriesModal" role="dialog" aria-modal="true" aria-labelledby="categoriesModalTitle">
    <div class="modal modal-wide">
        <button type="button" class="close-x" onclick="closeModal('categoriesModal')" aria-label="Close">&times;</button>
        <h2 id="categoriesModalTitle">Manage Categories</h2>
        <p class="modal-sub">Add a category, rename it in a separate window, or delete it and move it with its products to Category Archive.</p>

        @if($errors->has('category') || ($errors->any() && (old('form_context') === 'category_create' || old('form_context') === 'category_rename')))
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
                    <li style="display:flex;gap:10px;align-items:center;padding:8px 0;">
                        <span style="flex:1;">{{ $category->name }}</span>
                        <button type="button" class="btn btn-outline btn-sm" data-rename-category-id="{{ $category->id }}" data-name="{{ $category->name }}" onclick="openRenameCategory({{ $category->id }}, @js($category->name))">Rename</button>
                        <button type="button" class="btn btn-danger-outline btn-sm" onclick="openArchiveCategory({{ $category->id }}, @js($category->name), {{ $category->active_products_count }})">Delete</button>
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

{{-- Rename category modal --}}
<div class="modal-backdrop" id="renameCategoryModal" role="dialog" aria-modal="true" aria-labelledby="renameCategoryTitle" onclick="if(event.target === this) closeModal('renameCategoryModal')">
    <section class="modal" style="max-width:480px;">
        <button type="button" class="close-x" onclick="closeModal('renameCategoryModal')" aria-label="Close">&times;</button>
        <h2 id="renameCategoryTitle">Rename Category</h2>
        <p class="modal-sub">Enter the new name for <strong id="renameCategoryCurrentName"></strong>.</p>
        <form method="POST" id="renameCategoryForm" action="">
            @csrf
            @method('PUT')
            <input type="hidden" name="form_context" value="category_rename">
            <input type="hidden" name="category_id" id="renameCategoryId" value="{{ old('category_id') }}">
            <div class="form-group">
                <label for="renameCategoryName">New category name</label>
                <input type="text" id="renameCategoryName" name="name" class="form-control" value="{{ old('form_context') === 'category_rename' ? old('name') : '' }}" required maxlength="100">
                @if(old('form_context') === 'category_rename')
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                @endif
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('renameCategoryModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save New Name</button>
            </div>
        </form>
    </section>
</div>

{{-- Confirm category archive modal --}}
<div class="modal-backdrop" id="archiveCategoryConfirmModal" role="dialog" aria-modal="true" aria-labelledby="archiveCategoryConfirmTitle" onclick="if(event.target === this) closeModal('archiveCategoryConfirmModal')">
    <section class="modal archive-confirm-modal">
        <button type="button" class="close-x" onclick="closeModal('archiveCategoryConfirmModal')" aria-label="Close">&times;</button>
        <div class="archive-confirm-icon" aria-hidden="true">!</div>
        <h2 id="archiveCategoryConfirmTitle">Delete this category?</h2>
        <p class="modal-sub">The category and all its active products will be moved to Category Archive. You can restore them later with their current stock.</p>
        <div class="archive-product-name" id="archiveCategoryName"></div>
        <p class="modal-sub"><strong id="archiveCategoryProductCount">0</strong> active product(s) will also be archived.</p>
        <form method="POST" id="archiveCategoryForm" action="">
            @csrf
            @method('DELETE')
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('archiveCategoryConfirmModal')">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete Category</button>
            </div>
        </form>
    </section>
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
                    <label for="add_volume_amount">Product Volume (optional)</label>
                    <input type="number" id="add_volume_amount" name="volume_amount" class="form-control" value="{{ old('form_context') === 'add' ? old('volume_amount') : '' }}" min="0.01" step="0.01" placeholder="e.g. 500">
                    @if(old('form_context') === 'add')
                        @error('volume_amount')<div class="field-error">{{ $message }}</div>@enderror
                    @endif
                </div>
                <div class="form-group">
                    <label for="add_volume_unit">Unit</label>
                    <input type="hidden" id="add_volume_unit" name="volume_unit" value="{{ old('form_context') === 'add' ? old('volume_unit') : '' }}">
                    <div class="volume-unit-buttons" role="group" aria-label="Choose product volume unit">
                        @foreach(['' => 'None', 'mL' => 'mL', 'L' => 'L', 'gram' => 'gram', 'mg' => 'mg'] as $unitValue => $unitLabel)
                            <button type="button" class="btn btn-outline btn-sm volume-unit-button {{ (old('form_context') === 'add' ? old('volume_unit', '') : '') === $unitValue ? 'active' : '' }}" data-unit="{{ $unitValue }}" aria-pressed="{{ (old('form_context') === 'add' ? old('volume_unit', '') : '') === $unitValue ? 'true' : 'false' }}">{{ $unitLabel }}</button>
                        @endforeach
                    </div>
                    @if(old('form_context') === 'add')
                        @error('volume_unit')<div class="field-error">{{ $message }}</div>@enderror
                    @endif
                </div>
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
            <div class="form-group">
                <label for="add_reorder_point">Reorder Point</label>
                <input type="number" id="add_reorder_point" name="reorder_point" class="form-control" min="0" max="2147483647" step="1" required value="{{ old('form_context') === 'add' ? old('reorder_point') : '' }}">
                <div class="hint">Shows a low stock alert at or below this quantity.</div>
                @if(old('form_context') === 'add')
                    @error('reorder_point')<div class="field-error">{{ $message }}</div>@enderror
                @endif
            </div>
            <div class="form-group">
                <label for="add_expires_at">Expiration Date</label>
                <input type="date" id="add_expires_at" name="expires_at" min="{{ today()->toDateString() }}" required class="form-control" value="{{ old('form_context') === 'add' ? old('expires_at') : '' }}">
                <label><input type="checkbox" id="add_no_expiration_date" name="no_expiration_date" value="1" @checked(old('form_context') === 'add' && old('no_expiration_date'))> No expiration date</label>
                <div class="hint">Magno-notify isang linggo bago mag-expire.</div>
                @if(old('form_context') === 'add')
                    @error('expires_at')<div class="field-error">{{ $message }}</div>@enderror
                @endif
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
            <div class="form-group">
                <label for="edit_reorder_point">Reorder Point</label>
                <input type="number" id="edit_reorder_point" name="reorder_point" class="form-control" min="0" max="2147483647" step="1" required value="{{ old('form_context') === 'edit' ? old('reorder_point') : '' }}">
                <div class="hint">Shows a low stock alert at or below this quantity.</div>
                @if(old('form_context') === 'edit')
                    @error('reorder_point')<div class="field-error">{{ $message }}</div>@enderror
                @endif
            </div>
            <div class="form-group">
                <label for="edit_expires_at">Expiration Date</label>
                <input type="date" id="edit_expires_at" name="expires_at" min="{{ today()->toDateString() }}" required class="form-control" value="{{ old('form_context') === 'edit' ? old('expires_at') : '' }}">
                <label><input type="checkbox" id="edit_no_expiration_date" name="no_expiration_date" value="1" @checked(old('form_context') === 'edit' && old('no_expiration_date'))> No expiration date</label>
                <div class="hint">Magagamit ito para maglagay o mag-update ng expiry ng kasalukuyang produkto.</div>
                @if(old('form_context') === 'edit')
                    @error('expires_at')<div class="field-error">{{ $message }}</div>@enderror
                @endif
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
        <p class="modal-sub">Restore an individual product and set its stock. Products archived with a category are restored from Category Archive.</p>
        @if($archivedProducts->isNotEmpty())
            <div class="table-wrap archived-products-table">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Expiration Date</th>
                            <th class="num">Current Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archivedProducts as $archivedProduct)
                            <tr>
                                <td>
                                    <strong>{{ $archivedProduct->name }}</strong>
                                    @if($archivedProduct->category_archived)
                                        <div class="hint">Archived with its category</div>
                                    @endif
                                </td>
                                <td>{{ $archivedProduct->category?->name ?? '—' }}</td>
                                <td>
                                    {{ $archivedProduct->expires_at?->format('M d, Y') ?? '—' }}
                                    @if($archivedProduct->expires_at && $archivedProduct->expires_at->toDateString() < today()->toDateString())
                                        <div><span class="pill pill-red">EXPIRED</span></div>
                                    @endif
                                </td>
                                <td class="num">{{ number_format($archivedProduct->stock) }}</td>
                                <td>
                                    @if($archivedProduct->category_archived)
                                        <button type="button" class="btn btn-outline btn-sm" onclick="openModal('archivedCategoriesModal')">Restore Category</button>
                                    @else
                                        <button type="button" class="btn btn-outline btn-sm" data-restore-id="{{ $archivedProduct->id }}" data-restore-name="{{ $archivedProduct->name }}" data-restore-stock="{{ $archivedProduct->stock }}" data-restore-expires-at="{{ $archivedProduct->expires_at?->format('Y-m-d') ?? '' }}" data-restore-expired="{{ $archivedProduct->expires_at && $archivedProduct->expires_at->toDateString() < today()->toDateString() ? 'true' : 'false' }}" onclick="openRestoreProduct({{ $archivedProduct->id }}, @js($archivedProduct->name), {{ $archivedProduct->stock }}, this.dataset.restoreExpiresAt, this.dataset.restoreExpired === 'true')">Restore</button>
                                    @endif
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

{{-- Archived categories modal --}}
<div class="modal-backdrop" id="archivedCategoriesModal" role="dialog" aria-modal="true" aria-labelledby="archivedCategoriesTitle" onclick="if(event.target === this) closeModal('archivedCategoriesModal')">
    <section class="modal modal-wide">
        <button type="button" class="close-x" onclick="closeModal('archivedCategoriesModal')" aria-label="Close">&times;</button>
        <h2 id="archivedCategoriesTitle">Category Archive</h2>
        <p class="modal-sub">Restore a category to return it and its archived products to inventory. Product stock is preserved.</p>
        @if($archivedCategories->isNotEmpty())
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Category</th><th class="num">Products</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach($archivedCategories as $archivedCategory)
                            <tr>
                                <td><strong>{{ $archivedCategory->name }}</strong></td>
                                <td class="num">{{ number_format($archivedCategory->products_count) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('inventory.categories.restore', $archivedCategory) }}" style="margin:0;">
                                        @csrf
                                        <button type="submit" class="btn btn-outline btn-sm">Restore Category</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="muted mb-0">There are no archived categories.</p>
        @endif
        <div class="modal-actions"><button type="button" class="btn btn-outline" onclick="closeModal('archivedCategoriesModal')">Close</button></div>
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
            <div class="form-group">
                <label for="restoreExpiresAt">Expiration Date</label>
                <input type="date" id="restoreExpiresAt" name="expires_at" class="form-control" value="{{ session('modal') === 'restore' ? old('expires_at') : '' }}">
                <div class="hint" id="restoreExpirationHint">Kung walang petsang ilalagay, pananatilihin ang kasalukuyang expiry.</div>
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
                    <label for="adjustQty">New Stock Quantity</label>
                    <input type="number" id="adjustQty" name="stock" class="form-control" required min="0" step="1" placeholder="Enter total stock quantity">
                </div>
            </div>
            <div class="hint" style="margin-top:-8px;margin-bottom:14px;">Ilagay ang bagong kabuuang stock. Halimbawa, kung 10 ang current stock at gusto mong maging 15, ilagay ang 15.</div>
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

var inventorySelectAll = document.querySelector('.inventory-select-all');
var inventoryRowCheckboxes = Array.from(document.querySelectorAll('.inventory-row-select'));
var inventorySelectedCount = document.getElementById('inventorySelectedCount');

function updateInventorySelection() {
    var selectedRows = inventoryRowCheckboxes.filter(function (checkbox) { return checkbox.checked; });
    if (inventorySelectAll) {
        inventorySelectAll.checked = inventoryRowCheckboxes.length > 0 && selectedRows.length === inventoryRowCheckboxes.length;
        inventorySelectAll.indeterminate = selectedRows.length > 0 && selectedRows.length < inventoryRowCheckboxes.length;
    }
    if (inventorySelectedCount) {
        inventorySelectedCount.hidden = selectedRows.length === 0;
        inventorySelectedCount.textContent = selectedRows.length + (selectedRows.length === 1 ? ' product selected on this page.' : ' products selected on this page.');
    }
}

if (inventorySelectAll) {
    inventorySelectAll.addEventListener('change', function () {
        inventoryRowCheckboxes.forEach(function (checkbox) { checkbox.checked = inventorySelectAll.checked; });
        updateInventorySelection();
    });
}

inventoryRowCheckboxes.forEach(function (checkbox) {
    checkbox.addEventListener('change', updateInventorySelection);
});

function openRenameCategory(id, name, replacementName) {
    var form = document.getElementById('renameCategoryForm');
    form.action = @js(route('inventory.categories.update', ['category' => '__CATEGORY__'])).replace('__CATEGORY__', id);
    document.getElementById('renameCategoryId').value = id;
    document.getElementById('renameCategoryCurrentName').textContent = name;
    document.getElementById('renameCategoryName').value = replacementName || name;
    openModal('renameCategoryModal');
    document.getElementById('renameCategoryName').focus();
}

function openArchiveCategory(id, name, productCount) {
    document.getElementById('archiveCategoryForm').action = @js(route('inventory.categories.destroy', ['category' => '__CATEGORY__'])).replace('__CATEGORY__', id);
    document.getElementById('archiveCategoryName').textContent = name;
    document.getElementById('archiveCategoryProductCount').textContent = productCount;
    openModal('archiveCategoryConfirmModal');
}

function syncVolumeUnitButtons() {
    var selectedUnit = document.getElementById('add_volume_unit').value;
    document.querySelectorAll('.volume-unit-button').forEach(function (button) {
        var isSelected = button.dataset.unit === selectedUnit;
        button.classList.toggle('active', isSelected);
        button.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
    });
}

document.querySelectorAll('.volume-unit-button').forEach(function (button) {
    button.addEventListener('click', function () {
        document.getElementById('add_volume_unit').value = button.dataset.unit;
        syncVolumeUnitButtons();
    });
});
syncVolumeUnitButtons();

document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) backdrop.classList.remove('open');
    });
});

function syncExpirationDate(mode) {
    var checkbox = document.getElementById(mode + '_no_expiration_date');
    var date = document.getElementById(mode + '_expires_at');
    date.disabled = checkbox.checked;
    date.required = !checkbox.checked;
}

['add', 'edit'].forEach(function (mode) {
    document.getElementById(mode + '_no_expiration_date').addEventListener('change', function () {
        syncExpirationDate(mode);
    });
    syncExpirationDate(mode);
});

function openAddProduct() {
    var form = document.getElementById('addProductForm');
    if (form && '{{ old('form_context') }}' !== 'add') form.reset();
    syncExpirationDate('add');
    syncVolumeUnitButtons();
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
    document.getElementById('edit_reorder_point').value = d.reorder;
    document.getElementById('edit_expires_at').value = d.expiresAt || '';
    document.getElementById('edit_no_expiration_date').checked = !d.expiresAt;
    syncExpirationDate('edit');
    updateGeneratedEditProductId();
    validateSellingPrice(document.getElementById('edit_unit_price'), document.getElementById('edit_price'));
    openModal('editProductModal');
}

function openArchiveConfirm(productId, productName) {
    document.getElementById('archiveProductName').textContent = productName;
    document.getElementById('archiveProductForm').action = "{{ route('inventory.archive', ['product' => '__ID__']) }}".replace('__ID__', productId);
    openModal('archiveConfirmModal');
}

function openRestoreProduct(productId, productName, currentStock, expiresAt, isExpired) {
    document.getElementById('restoreProductName').textContent = productName;
    document.getElementById('restoreCurrentStock').value = currentStock;
    document.getElementById('restoreStock').value = currentStock;
    document.getElementById('restoreExpiresAt').value = isExpired ? '' : (expiresAt || '');
    document.getElementById('restoreExpiresAt').required = Boolean(isExpired);
    document.getElementById('restoreExpirationHint').textContent = isExpired
        ? 'Expired ang produktong ito. Maglagay ng bagong expiration date ngayon o sa hinaharap bago i-restore.'
        : 'Kung walang petsang ilalagay, pananatilihin ang kasalukuyang expiry.';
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
                document.getElementById('edit_reorder_point').value = @json(old('reorder_point')) ?? editButton.dataset.reorder;
                document.getElementById('edit_no_expiration_date').checked = Boolean(@json(old('no_expiration_date')));
                document.getElementById('edit_expires_at').value = @json(old('expires_at')) || '';
                syncExpirationDate('edit');
                document.getElementById('edit_price').value = @json(old('price')) || editButton.dataset.price;
                validateSellingPrice(document.getElementById('edit_unit_price'), document.getElementById('edit_price'));
            }
        }
        openModal('editProductModal');
    }
    if (modal === 'categories' || ctx === 'category_create') {
        openModal('categoriesModal');
    }
    if (modal === 'rename_category' || ctx === 'category_rename') {
        var renameId = @json(old('category_id'));
        var renameButton = renameId ? document.querySelector('[data-rename-category-id="' + renameId + '"]') : null;
        var renameName = renameButton ? renameButton.dataset.name : '';
        openRenameCategory(renameId, renameName, @json(old('name')));
    }
    if (modal === 'restore' && restoreId) {
        var restoreButton = document.querySelector('[data-restore-id="' + restoreId + '"]');
        if (restoreButton) {
            openRestoreProduct(restoreId, restoreButton.dataset.restoreName, restoreButton.dataset.restoreStock, restoreButton.dataset.restoreExpiresAt, restoreButton.dataset.restoreExpired === 'true');
            document.getElementById('restoreStock').value = @json(old('stock')) || restoreButton.dataset.restoreStock;
            document.getElementById('restoreExpiresAt').value = @json(old('expires_at')) || document.getElementById('restoreExpiresAt').value;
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
