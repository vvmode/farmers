@extends('layouts.app')

@section('title', 'Add New Item')

@section('content')
<h1 style="margin-bottom: 2rem;">Add New Item</h1>

<div class="card">
    <form action="{{ route('seller.items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="name">Item Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="price">Price ($)</label>
            <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" value="{{ old('price') }}" required>
        </div>

        <div class="form-group">
            <label for="stock">Stock Quantity</label>
            <input type="number" id="stock" name="stock" class="form-control" min="0" value="{{ old('stock', 0) }}" required>
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-success">Create Item</button>
            <a href="{{ route('seller.items.index') }}" class="btn btn-danger">Cancel</a>
        </div>
    </form>
</div>
@endsection
