@extends('layout')

@section('title', 'Products')

@section('content')
<h2>Products</h2>
<form method="get">
    <input type="search" name="q" value="{{ $q }}">
    <button type="submit">Search</button>
</form>
<table>
    <tr><th>Image</th><th>Name</th><th>Price</th></tr>
    @forelse ($products as $product)
        @include('partials.product', ['product' => $product])
    @empty
        <tr><td colspan="3">No products found.</td></tr>
    @endforelse
</table>
@endsection
