@extends('layouts.admin')

@section('content')

<h2>Edit Product</h2>

<form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $product->name }}"><br><br>
    <input type="text" name="price" value="{{ $product->price }}"><br><br>
    <input type="number" name="stock" class="form-control" 
            value="{{ $product->stock }}" min="0" required>

    <p>Current Image:</p>
    <img src="{{ asset('uploads/'.$product->image) }}" width="100">
      <br><br>
    <input type="file" name="image">  <br><br>
    
    <select name="category_id">
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <br><br>
    <button>Update</button>
</form>

@endsection
