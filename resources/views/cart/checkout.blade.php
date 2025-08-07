@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="alert alert-success">
        <h4 class="mb-0">Thank you! Your order has been placed successfully.</h4>
        <p class="mt-2">You can view your orders in <a href="{{ route('orders.index') }}">My Orders</a>.</p>
    </div>
@endsection