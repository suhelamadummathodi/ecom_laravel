@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Search Results for "{{ $query }}"</h2>
    @include('products._grid', ['products' => $products])
</div>
@endsection