@extends('layouts.admin-layout')
@section('title','Categories')
@section('content')
<h2>Edit Category</h2>
<form action="{{route('categories.update',$category)}}" method="POST">
    @csrf
    @method('PUT')
<label for="exampleInputEmail1" class="form-label">Name</label>
        <input type="text" name="name" value="{{$category->name}}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection
