@extends('layouts.admin-layout')
@section('title','Create Categories')
@section('content')
<h2>Add Category</h2>
<form method="POST" action="{{route('categories.store')}}">
    @csrf
    <div class="mb-3">
        @error('name')
        <div class="alert alert-danger m-3">{{ $message }}</div>
        @enderror
        <label for="exampleInputEmail1" class="form-label">Name</label>
        <input type="text" name="name" class="form-control @error('title') is-invalid @enderror" id="exampleInputEmail1" aria-describedby="emailHelp">
    </div>
    <button type="submit" class="btn btn-success">Save</button>
</form>
@endsection
