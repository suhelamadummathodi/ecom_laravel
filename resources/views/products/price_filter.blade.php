@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Products in ₹{{ $minPrice }} - ₹{{ $maxPrice }}</h2>
    @include('products._grid', ['products' => $products])
</div>
@endsection