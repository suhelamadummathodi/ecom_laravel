@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">My Orders</h2>

    @foreach ($orders as $order)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Order #{{ $order->order_number ?? $order->id }}</h5>
                <p class="card-text">Date: {{ $order->order_date ?? $order->created_at->format('Y-m-d') }}</p>
                <p class="card-text">Status: <strong>{{ ucfirst($order->status) }}</strong></p>
                <p class="card-text">Total: ₹{{ number_format($order->total_price, 2) }}</p>
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary btn-sm">View Details</a>
            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
</div>
@endsection