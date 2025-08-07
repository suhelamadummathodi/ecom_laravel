@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Product</h2>

    <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('products.form')
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection