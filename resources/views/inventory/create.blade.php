@extends('layouts.app')

@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('content')
<a href="{{ route('inventory.index') }}" class="back-link">&larr; Back to Inventory</a>

<div class="card" style="max-width:640px;">
    <h2 class="mb-3">Add Product</h2>

    @if($errors->any())
        <div class="alert-box">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="wizard-progress">
        <div class="wizard-bar" id="wizardBar" style="width:50%;"></div>
    </div>

    <form method="POST" action="{{ route('inventory.store') }}" id="addProductForm">
        @csrf

        {{-- Step 1: Basics --}}
        <div class="wizard-step active" id="step1">
            <div class="wizard-step-title">Step 1 of 2 — Basics</div>

            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="255" placeholder="e.g. Bottled Water 500ml">
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="sku">SKU</label>
                <input type="text" id="sku" name="sku" class="form-control" value="{{ old('sku') }}" maxlength="100" placeholder="Auto-generated if left blank">
                <div class="hint">Leave blank to auto-generate a SKU.</div>
                @error('sku')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="category_id">Category *</label>
                <select id="category_id" name="category_id" class="form-select" required>
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="price">Selling Price (₱) *</label>
                <input type="number" id="price" name="price" class="form-control" value="{{ old('price') }}" required min="0" step="0.01" placeholder="0.00">
                <div class="hint">Enter the price in pesos, e.g. 25.00</div>
                @error('price')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="wizard-actions">
                <span></span>
                <button type="button" class="btn btn-primary" onclick="goToStep(2)">Next: Inventory &rarr;</button>
            </div>
        </div>

        {{-- Step 2: Inventory --}}
        <div class="wizard-step" id="step2">
            <div class="wizard-step-title">Step 2 of 2 — Inventory</div>

            <div class="form-group">
                <label for="cost_price">Cost Price (₱)</label>
                <input type="number" id="cost_price" name="cost_price" class="form-control" value="{{ old('cost_price') }}" min="0" step="0.01" placeholder="0.00">
                <div class="hint">Used to compute profit. Leave blank if unknown.</div>
                @error('cost_price')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="stock">Stock Quantity</label>
                <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" step="1">
                @error('stock')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="reorder_point">Reorder Point</label>
                <input type="number" id="reorder_point" name="reorder_point" class="form-control" value="{{ old('reorder_point', 10) }}" min="0" step="1">
                <div class="hint">A low stock alert is shown when stock reaches this level.</div>
                @error('reorder_point')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="wizard-actions">
                <button type="button" class="btn btn-outline" onclick="goToStep(1)">&larr; Back</button>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function goToStep(step) {
    if (step === 2) {
        // Validate Step 1 basics before advancing
        var name = document.getElementById('name');
        var category = document.getElementById('category_id');
        var price = document.getElementById('price');
        if (!name.value.trim()) { name.focus(); name.reportValidity(); return; }
        if (!category.value) { category.focus(); category.reportValidity(); return; }
        if (!price.value || parseFloat(price.value) < 0) { price.focus(); price.reportValidity(); return; }
    }
    document.getElementById('step1').classList.toggle('active', step === 1);
    document.getElementById('step2').classList.toggle('active', step === 2);
    document.getElementById('wizardBar').style.width = step === 1 ? '50%' : '100%';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// If validation failed on the server, reopen the step that has errors
@if($errors->has('cost_price') || $errors->has('stock') || $errors->has('reorder_point'))
    goToStep(2);
@endif
</script>
@endpush
