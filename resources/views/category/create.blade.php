@extends('layouts.admin')

@section('content')

<h2>Add Category</h2>

<form method="POST" action="{{ route('categories.store') }}">
    @csrf
    <input type="text" name="name" placeholder="Category name">
    <button>Save</button>
</form>

@endsection
