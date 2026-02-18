@extends('layouts.admin')

@section('content')

<h2>Products of: {{ $category->name }}</h2>

<a href="{{ route('categories.index') }}">⬅ Back</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Photo</th>
    </tr>

    @forelse($category->products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        <td>₹{{ $product->price }}</td>
        <td><img src="{{ asset('uploads/'.$product->image) }}" width="100"></td>
    </tr>
    @empty
    <tr>
        <td colspan="4">No products</td>
    </tr>
    @endforelse
</table>

@endsection
