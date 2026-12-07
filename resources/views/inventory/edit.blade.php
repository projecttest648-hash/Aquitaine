@extends('layouts.app')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<a href="{{ route('inventory.index') }}" class="back-link">&larr; Back to Inventory</a>

<div class="card mb-4" style="max-width:640px;">
    <h2 class="mb-3">Edit Product — {{ $product->name }}</h2>

    @if($errors->any())
        <div class="alert-box">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('inventory.update', $product) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Product Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $product->name) }}" required maxlength="255">
            @error('name')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="sku">SKU</label>
            <input type="text" id="sku" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" maxlength="100">
            @error('sku')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Selling Price (₱) *</label>
                <input type="number" id="price" name="price" class="form-control" value="{{ old('price', number_format($product->selling_price / 100, 2, '.', '')) }}" required min="0" step="0.01">
                @error('price')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="cost_price">Cost Price (₱)</label>
                <input type="number" id="cost_price" name="cost_price" class="form-control" value="{{ old('cost_price', $product->cost_price !== null ? number_format($product->cost_price / 100, 2, '.', '') : '') }}" min="0" step="0.01">
                @error('cost_price')<div class="field-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="stock">Stock Quantity</label>
                <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" step="1">
                @error('stock')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="reorder_point">Reorder Point</label>
                <input type="number" id="reorder_point" name="reorder_point" class="form-control" value="{{ old('reorder_point', $product->reorder_point) }}" min="0" step="1">
                @error('reorder_point')<div class="field-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-group">
            <span class="pill {{ $product->stock <= 0 ? 'pill-red' : ($product->stock <= $product->reorder_point ? 'pill-amber' : 'pill-green') }}">
                {{ $product->stock <= 0 ? 'OUT OF STOCK' : ($product->stock <= $product->reorder_point ? 'LOW STOCK' : 'IN STOCK') }}
            </span>
        </div>

        <div class="wizard-actions">
            <a href="{{ route('inventory.index') }}" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>

<div class="card" style="max-width:640px;">
    <h2>Adjust Stock</h2>
    <p class="muted">Record a stock change for <strong>{{ $product->name }}</strong>. Current stock: <strong>{{ $product->stock }}</strong></p>

    <form method="POST" action="{{ route('inventory.adjust-stock', $product) }}">
        @csrf
        <div class="form-group">
            <label for="qty_change">Quantity Change</label>
            <input type="number" id="qty_change" name="qty_change" class="form-control" required step="1" placeholder="e.g. 10 or -5">
            <div class="hint">Use a positive number to add stock, a negative number to remove stock.</div>
        </div>
        <div class="form-group">
            <label for="note">Note / Reason</label>
            <input type="text" id="note" name="note" class="form-control" placeholder="e.g. Delivery received" maxlength="255">
        </div>
        <button type="submit" class="btn btn-primary">Save Adjustment</button>
    </form>
</div>
@endsection
