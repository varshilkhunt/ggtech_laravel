@extends('layouts.admin')

@section('content')

<h2>Products</h2>

<a href="{{ route('products.create') }}">➕ Add Product</a>
<br><br>

<table border="1" cellpadding="10" >
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Photo</th>
    <th>Category</th>

    <th colspan="2">Action</th>
</tr>

@foreach($products as $p)
<tr>
    <td>{{ $p->id }}</td>
    <td>{{ $p->name }}</td>
    <td>{{ $p->price }}</td>
    <td>{{ $p->stock }}</td>

    <td><img src="{{ asset('uploads/'.$p->image) }}" width="100">
</td>
    <td>{{ $p->category->name }}</td>

    <td>
        <a href="{{ route('products.edit', $p->id) }}">Edit</a>
</td>
    <td>
        <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Delete this product?')">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</table>

@endsection
