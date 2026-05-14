<x-app-layout>
<div class="container mt-4">
    <h2>Edit Product</h2>
    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" 
                   class="form-control" value="{{ $product->name }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" 
                   class="form-control" step="0.01" value="{{ $product->price }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" 
                      class="form-control" rows="3">{{ $product->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</x-app-layout>