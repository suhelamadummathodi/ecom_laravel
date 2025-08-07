<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}">
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Price</label>
    <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price', $product->price ?? '') }}">
</div>

<div class="mb-3">
    <label>Category ID</label>
    <input type="number" name="category_id" class="form-control" value="{{ old('category_id', $product->category_id ?? '') }}">
</div>

<div class="mb-3">
    <label>Upload Images</label>
    <input type="file" name="images[]" class="form-control" multiple>
</div>