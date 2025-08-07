@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Products Sorted by Price ({{ $direction == 'asc' ? 'Low to High' : 'High to Low' }})</h2>
    @include('products._grid', ['products' => $products])
</div>
@endsection