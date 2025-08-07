@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Product</h2>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('products.form')
        <button type="submit" class="btn btn-success">Create</button>
    </form>
</div>
@endsection