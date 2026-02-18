@extends('layouts.admin')

@section('content')

<h2>Add Product</h2>
@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @csrf

    <input type="text" name="name" placeholder="Product name"><br><br>
    <input type="text" name="price" placeholder="Price"><br><br>
    <input type="number" name="stock" class="form-control" min="0" required placeholder="Stock"><br><br>
    <input type="file" name="image"><br><br>
    

    <select name="category_id">
        <option value="">Select Category</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <br><br>
    <button>Save</button>
</form>

@endsection
