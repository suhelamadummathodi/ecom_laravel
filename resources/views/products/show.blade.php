@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $product->name }}</h2>

    <div class="row">
        <div class="col-md-6">
            @foreach($product->images as $image)
                <img src="{{ $image->image_path }}" class="img-fluid mb-2" alt="Product Image">
            @endforeach
        </div>
        <div class="col-md-6">
            <p class="text-muted">₹{{ number_format($product->price, 2) }}</p>
            <p>{{ $product->description }}</p>
            <p>Status: <strong>{{ $product->is_active ? 'Active' : 'Inactive' }}</strong></p>
            <form action="{{ route('cart.update') }}" method="POST" class="mt-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <div class="input-group mb-3" style="max-width: 200px;">
                    <input type="number" name="quantity" class="form-control" value="1" min="1">
                    <button type="submit" class="btn btn-success">Add to Cart</button>
                </div>
            </form>

            <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to Products</a>
        </div>
    </div>
</div>
@endsection