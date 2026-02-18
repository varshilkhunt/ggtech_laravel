@extends('layouts.admin')

@section('content')

<h2>Edit Category</h2>

<form method="POST" action="{{ route('categories.update', $category->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $category->name }}">
    <button>Update</button>
</form>

@endsection
