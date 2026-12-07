@extends('layouts.app')

@section('title', 'Inventory')
@section('page-title', 'Inventory')

@section('content')
<div class="page-head">
    <div class="tabs">
        <a href="{{ route('inventory.index', ['tab' => 'active']) }}" class="tab {{ $tab === 'active' ? 'active' : '' }}">
            Active Products <span class="count">{{ $activeCount }}</span>
        </a>
        @if($isAdmin)
            <a href="{{ route('inventory.index', ['tab' => 'archived']) }}" class="tab {{ $tab === 'archived' ? 'active' : '' }}">
                Archived <span class="count">{{ $archivedCount }}</span>
            </a>
        @endif
    </div>

    @if($isAdmin)
        <div class="page-actions">
            <a href="{{ route('inventory.stock-history') }}" class="btn btn-outline">Stock History</a>
            <button type="button" class="btn btn-outline" onclick="openModal('categoriesModal')">+ Category</button>
            <button type="button" class="btn btn-primary" onclick="openAddProduct()">+ Add Product</button>
        </div>
    @endif
</div>

<div class="card mb-4">
    <form method="GET" action="{{ route('inventory.index') }}" class="filter-card">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="filter-field">
            <label for="search">Search</label>
            <input type="search" id="search" name="search" class="form-control"
                   placeholder="Search by name or SKU..." value="{{ $search }}">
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
                    <th class="num">Price</th>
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
                            <span class="cell-sub mono">{{ $product->sku }}</span>
                        </td>
                        <td>{{ $product->category->name ?? '—' }}</td>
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
                                        <form method="POST" action="{{ route('inventory.restore', $product) }}" class="restore-form" style="margin:0;">
                                            @csrf
                                            <button type="submit" class="icon-btn" title="Restore" aria-label="Restore">
                                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                            </button>
                                        </form>
                                        <button type="button" class="icon-btn" title="Edit" aria-label="Edit"
                                                data-id="{{ $product->id }}"
                                                data-name="{{ e($product->name) }}"
                                                data-sku="{{ e($product->sku) }}"
                                                data-category="{{ $product->category_id }}"
                                                data-price="{{ number_format($product->selling_price / 100, 2, '.', '') }}"
                                                data-cost="{{ $product->cost_price !== null ? number_format($product->cost_price / 100, 2, '.', '') : '' }}"
                                                data-stock="{{ $product->stock }}"
                                                data-reorder="{{ $product->reorder_point }}"
                                                onclick="openEditProduct(this)">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/><path d="m15 5 4 4"/></svg>
                                        </button>
                                    @else
                                        <button type="button" class="icon-btn" title="Adjust Stock" aria-label="Adjust stock"
                                                onclick="openAdjustStock({{ $product->id }}, @js($product->name), {{ $product->stock }})">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 10h6"/><path d="m5 7-3 3 3 3"/><path d="M22 14h-6"/><path d="m19 11 3 3-3 3"/><path d="M8 4h8v4H8z"/><path d="M8 16h8v4H8z"/></svg>
                                        </button>
                                        <button type="button" class="icon-btn" title="Edit" aria-label="Edit"
                                                data-id="{{ $product->id }}"
                                                data-name="{{ e($product->name) }}"
                                                data-sku="{{ e($product->sku) }}"
                                                data-category="{{ $product->category_id }}"
                                                data-price="{{ number_format($product->selling_price / 100, 2, '.', '') }}"
                                                data-cost="{{ $product->cost_price !== null ? number_format($product->cost_price / 100, 2, '.', '') : '' }}"
                                                data-stock="{{ $product->stock }}"
                                                data-reorder="{{ $product->reorder_point }}"
                                                onclick="openEditProduct(this)">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/><path d="m15 5 4 4"/></svg>
                                        </button>
                                        <form method="POST" action="{{ route('inventory.archive', $product) }}" class="archive-form" style="margin:0;">
                                            @csrf
                                            <button type="submit" class="icon-btn" title="Archive" aria-label="Archive">
                                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="{{ $isAdmin ? 6 : 5 }}">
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

        <div class="wizard-progress"><div class="wizard-bar" id="addWizardBar" style="width:50%;"></div></div>

        <form method="POST" action="{{ route('inventory.store') }}" id="addProductForm">
            @csrf
            <input type="hidden" name="form_context" value="add">

            <div class="wizard-step active" id="addStep1">
                <div class="wizard-step-title">Step 1 of 2 ? Basics</div>
                <div class="form-group">
                    <label for="add_name">Product Name *</label>
                    <input type="text" id="add_name" name="name" class="form-control" value="{{ old('form_context') === 'add' ? old('name') : '' }}" required maxlength="255" placeholder="e.g. Bottled Water 500ml">
                </div>
                <div class="form-group">
                    <label for="add_sku">SKU</label>
                    <input type="text" id="add_sku" name="sku" class="form-control" value="{{ old('form_context') === 'add' ? old('sku') : '' }}" maxlength="100" placeholder="Auto-generated if left blank">
                    <div class="hint">Leave blank to auto-generate a SKU.</div>
                </div>
                <div class="form-group">
                    <label for="add_category_id">Category *</label>
                    <select id="add_category_id" name="category_id" class="form-select" required>
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('form_context') === 'add' && (string)old('category_id') === (string)$category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="add_price">Selling Price (?) *</label>
                    <input type="number" id="add_price" name="price" class="form-control" value="{{ old('form_context') === 'add' ? old('price') : '' }}" required min="0" step="0.01" placeholder="0.00">
                    <div class="hint">Enter the price in pesos, e.g. 25.00</div>
                </div>
                <div class="wizard-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addProductModal')">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="goToAddStep(2)">Next: Inventory &rarr;</button>
                </div>
            </div>

            <div class="wizard-step" id="addStep2">
                <div class="wizard-step-title">Step 2 of 2 ? Inventory</div>
                <div class="form-group">
                    <label for="add_cost_price">Cost Price (?)</label>
                    <input type="number" id="add_cost_price" name="cost_price" class="form-control" value="{{ old('form_context') === 'add' ? old('cost_price') : '' }}" min="0" step="0.01" placeholder="0.00">
                    <div class="hint">Used to compute profit. Leave blank if unknown.</div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="add_stock">Stock Quantity</label>
                        <input type="number" id="add_stock" name="stock" class="form-control" value="{{ old('form_context') === 'add' ? old('stock', 0) : 0 }}" min="0" step="1">
                    </div>
                    <div class="form-group">
                        <label for="add_reorder_point">Reorder Point</label>
                        <input type="number" id="add_reorder_point" name="reorder_point" class="form-control" value="{{ old('form_context') === 'add' ? old('reorder_point', 5) : 5 }}" min="0" step="1">
                    </div>
                </div>
                <div class="hint" style="margin-top:-6px;margin-bottom:14px;">A low stock alert is shown when stock reaches the reorder point.</div>
                <div class="wizard-actions">
                    <button type="button" class="btn btn-outline" onclick="goToAddStep(1)">&larr; Back</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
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

        <div class="wizard-progress"><div class="wizard-bar" id="editWizardBar" style="width:50%;"></div></div>

        <form method="POST" id="editProductForm" action="">
            @csrf
            @method('PUT')
            <input type="hidden" name="form_context" value="edit">
            <input type="hidden" name="product_id" id="edit_product_id" value="{{ old('form_context') === 'edit' ? old('product_id') : '' }}">

            <div class="wizard-step active" id="editStep1">
                <div class="wizard-step-title">Step 1 of 2 ? Basics</div>
                <div class="form-group">
                    <label for="edit_name">Product Name *</label>
                    <input type="text" id="edit_name" name="name" class="form-control" value="{{ old('form_context') === 'edit' ? old('name') : '' }}" required maxlength="255">
                </div>
                <div class="form-group">
                    <label for="edit_sku">SKU</label>
                    <input type="text" id="edit_sku" name="sku" class="form-control" value="{{ old('form_context') === 'edit' ? old('sku') : '' }}" maxlength="100">
                </div>
                <div class="form-group">
                    <label for="edit_category_id">Category *</label>
                    <select id="edit_category_id" name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('form_context') === 'edit' && (string)old('category_id') === (string)$category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_price">Selling Price (?) *</label>
                    <input type="number" id="edit_price" name="price" class="form-control" value="{{ old('form_context') === 'edit' ? old('price') : '' }}" required min="0" step="0.01">
                </div>
                <div class="wizard-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('editProductModal')">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="goToEditStep(2)">Next: Inventory &rarr;</button>
                </div>
            </div>

            <div class="wizard-step" id="editStep2">
                <div class="wizard-step-title">Step 2 of 2 ? Inventory</div>
                <div class="form-group">
                    <label for="edit_cost_price">Cost Price (?)</label>
                    <input type="number" id="edit_cost_price" name="cost_price" class="form-control" value="{{ old('form_context') === 'edit' ? old('cost_price') : '' }}" min="0" step="0.01">
                    <div class="hint">Used to compute profit. Leave blank if unknown.</div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_stock">Stock Quantity</label>
                        <input type="number" id="edit_stock" name="stock" class="form-control" value="{{ old('form_context') === 'edit' ? old('stock') : '' }}" min="0" step="1">
                    </div>
                    <div class="form-group">
                        <label for="edit_reorder_point">Reorder Point</label>
                        <input type="number" id="edit_reorder_point" name="reorder_point" class="form-control" value="{{ old('form_context') === 'edit' ? old('reorder_point') : '' }}" min="0" step="1">
                    </div>
                </div>
                <div class="hint" style="margin-top:-6px;margin-bottom:14px;">A low stock alert is shown when stock reaches the reorder point.</div>
                <div class="wizard-actions">
                    <button type="button" class="btn btn-outline" onclick="goToEditStep(1)">&larr; Back</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Adjust Stock modal --}}
<div class="modal-backdrop" id="adjustStockModal" role="dialog" aria-modal="true" aria-labelledby="adjustStockTitle">
    <div class="modal">
        <button type="button" class="close-x" onclick="closeModal('adjustStockModal')" aria-label="Close">&times;</button>
        <h2 id="adjustStockTitle">Adjust Stock</h2>
        <p class="modal-sub"><span id="adjustProductName"></span> ? Current stock: <strong id="adjustCurrentStock"></strong></p>
        <form method="POST" id="adjustStockForm" action="">
            @csrf
            <div class="form-group">
                <label for="adjustQty">Quantity Change</label>
                <input type="number" id="adjustQty" name="qty_change" class="form-control" required step="1" placeholder="e.g. 10 or -5">
                <div class="hint">Use a positive number to add stock, a negative number to remove stock.</div>
            </div>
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

function showWizardStep(prefix, step) {
    var s1 = document.getElementById(prefix + 'Step1');
    var s2 = document.getElementById(prefix + 'Step2');
    var bar = document.getElementById(prefix + 'WizardBar');
    if (s1) s1.classList.toggle('active', step === 1);
    if (s2) s2.classList.toggle('active', step === 2);
    if (bar) bar.style.width = step === 1 ? '50%' : '100%';
}

function validateProductStep(prefix) {
    var name = document.getElementById(prefix + '_name');
    var category = document.getElementById(prefix + '_category_id');
    var price = document.getElementById(prefix + '_price');
    if (!name.value.trim()) { name.focus(); name.reportValidity(); return false; }
    if (!category.value) { category.focus(); category.reportValidity(); return false; }
    if (price.value === '' || parseFloat(price.value) < 0) { price.focus(); price.reportValidity(); return false; }
    return true;
}

function openAddProduct() {
    var form = document.getElementById('addProductForm');
    if (form && '{{ old('form_context') }}' !== 'add') form.reset();
    showWizardStep('add', 1);
    openModal('addProductModal');
}
function goToAddStep(step) {
    if (step === 2 && !validateProductStep('add')) return;
    showWizardStep('add', step);
}

function openEditProduct(btn) {
    var d = btn.dataset;
    document.getElementById('editProductTitle').textContent = 'Edit Product ? ' + d.name;
    document.getElementById('editProductForm').action = "{{ route('inventory.update', ['product' => '__ID__']) }}".replace('__ID__', d.id);
    document.getElementById('edit_product_id').value = d.id;
    document.getElementById('edit_name').value = d.name || '';
    document.getElementById('edit_sku').value = d.sku || '';
    document.getElementById('edit_category_id').value = d.category || '';
    document.getElementById('edit_price').value = d.price || '';
    document.getElementById('edit_cost_price').value = d.cost || '';
    document.getElementById('edit_stock').value = d.stock || 0;
    document.getElementById('edit_reorder_point').value = d.reorder || 0;
    showWizardStep('edit', 1);
    openModal('editProductModal');
}
function goToEditStep(step) {
    if (step === 2 && !validateProductStep('edit')) return;
    showWizardStep('edit', step);
}

function openAdjustStock(productId, productName, currentStock) {
    document.getElementById('adjustProductName').textContent = productName;
    document.getElementById('adjustCurrentStock').textContent = currentStock;
    document.getElementById('adjustStockForm').action = "{{ route('inventory.adjust-stock', ['product' => '__ID__']) }}".replace('__ID__', productId);
    document.getElementById('adjustQty').value = '';
    document.getElementById('adjustNote').value = '';
    openModal('adjustStockModal');
}

document.querySelectorAll('.archive-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm('Are you sure you want to archive this product?')) e.preventDefault();
    });
});
document.querySelectorAll('.restore-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm('Are you sure you want to restore this product?')) e.preventDefault();
    });
});

(function () {
    var modal = @json(session('modal'));
    var ctx = @json(old('form_context'));
    var editId = @json(session('edit_product_id'));

    if (modal === 'add' || ctx === 'add') {
        showWizardStep('add', ({{ $errors->has('cost_price') || $errors->has('stock') || $errors->has('reorder_point') ? 'true' : 'false' }} && ctx === 'add') ? 2 : 1);
        openModal('addProductModal');
    }
    if (modal === 'edit' || ctx === 'edit') {
        var id = editId || @json(old('product_id'));
        if (id) {
            document.getElementById('editProductForm').action = "{{ route('inventory.update', ['product' => '__ID__']) }}".replace('__ID__', id);
            document.getElementById('editProductTitle').textContent = 'Edit Product';
        }
        showWizardStep('edit', ({{ $errors->has('cost_price') || $errors->has('stock') || $errors->has('reorder_point') ? 'true' : 'false' }} && ctx === 'edit') ? 2 : 1);
        openModal('editProductModal');
    }
    if (modal === 'categories' || ctx === 'category_create' || ctx === 'category_rename') {
        openModal('categoriesModal');
    }
    if (@json(request('open')) === 'add') { openAddProduct(); }
    if (@json(request('edit'))) {
        var btn = document.querySelector('[data-id="' + @json(request('edit')) + '"]');
        if (btn) openEditProduct(btn);
    }
})();
</script>
@endpush
