@extends('layouts.admin')

@section('content')

<h2>Categories</h2>

<a href="{{ route('categories.create') }}">➕ Add Category</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Products</th>
        <th colspan="2">Action</th>
    </tr>

    @foreach($categories as $cat)
    <tr>
        <td>{{ $cat->id }}</td>
        <td>{{ $cat->name }}</td>

        <td>
            <a href="{{ route('categories.products', $cat->id) }}">
                👁 View Products ({{ $cat->products->count() }})
            </a>
        </td>


        <td>
            <a href="{{ route('categories.edit',$cat->id) }}">Edit</a>
        </td>

        <td>
            <form method="POST" action="{{ route('categories.destroy',$cat->id) }}">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Delete this category?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>


@endsection
