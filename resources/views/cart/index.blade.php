@extends('layouts.app')

@section('title', 'Your Cart')

@section('content')
<div class="container">
    <h2 class="mb-4">Your Shopping Cart</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($cartItems->isEmpty())
        <div class="alert alert-info">
            Your cart is empty. <a href="{{ route('products.index') }}" class="alert-link">Continue Shopping</a>.
        </div>
    @else
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th style="width: 120px;">Price</th>
                    <th style="width: 160px;">Quantity</th>
                    <th style="width: 120px;">Total</th>
                    <th style="width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cartItems as $cart)
                    @foreach ($cart->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>₹{{ number_format($item->price, 2) }}</td>
                            <td>
                                <form action="{{ route('cart.update') }}" method="POST" class="d-flex">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product_id }}">

                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                           class="form-control form-control-sm me-2" style="width: 70px;">

                                    <button class="btn btn-sm btn-outline-secondary" type="submit">Update</button>
                                </form>
                            </td>
                            <td>₹{{ number_format($item->totalPrice(), 2) }}</td>
                            <td>
                                <form action="{{ route('cart.update') }}" method="POST" onsubmit="return confirm('Remove item from cart?')">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                    <input type="hidden" name="quantity" value="0">
                                    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">← Continue Shopping</a>

            <div>
                <strong>Total: ₹{{ number_format($cartItems->sum(fn($c) => $c->total()), 2) }}</strong>

                <form action="{{ route('cart.checkout') }}" method="POST" class="d-inline-block ms-3">
                    @csrf
                    <div class="mb-3">
                        <label for="shipping_address">Shipping Address</label>
                        <textarea name="shipping_address" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Checkout</button>
                </form>
                
            </div>
        </div>
    @endif
</div>
@endsection
