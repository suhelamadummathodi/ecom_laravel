@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Products by Category</h2>
    @include('products._grid', ['products' => $products])
</div>
@endsection