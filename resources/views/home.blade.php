@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="container my-4">
        <h1>Welcome to Ecom App</h1>
        <p>Explore our latest products!</p>
        
        <div class="row">
            @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($product->images->first()?->image_path)
                            <img src="{{ asset($product->images->first()->image_path) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <img src="{{ asset('images/no-image.png') }}" class="card-img-top" alt="No Image" style="height: 200px; object-fit: cover;">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted">₹{{ number_format($product->price, 2) }}</p>
                            <p class="card-text">{{ Str::limit($product->description, 80) }}</p>
                            
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary mt-auto">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col">
                    <p>No products available.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection