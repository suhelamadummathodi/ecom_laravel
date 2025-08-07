@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Order #{{ $order->id }}</h2>

    <div class="mb-3">
        <strong>Order Date:</strong> {{ $order->order_date ?? $order->created_at->format('Y-m-d H:i') }}<br>
        <strong>Status:</strong> {{ ucfirst($order->status) }}<br>
        <strong>Shipping Address:</strong> {{ $order->shipping_address }}<br>
        <strong>Total Price:</strong> ₹{{ number_format($order->total_price, 2) }}
    </div>

    @if($order->items->isEmpty())
        <div class="alert alert-info">No items in this order.</div>
    @else
        <form action="{{ route('orders.remove_items', $order->id) }}" method="POST">
            @csrf

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            <input type="checkbox" name="item_ids[]" value="{{ $item->id }}">
                        </td>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₹{{ number_format($item->price, 2) }}</td>
                        <td>₹{{ number_format($item->totalPrice(), 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to remove selected items?')">
                Remove Selected Items
            </button>
        </form>
    @endif

    <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-3">Back to Orders</a>
</div>
@endsection
