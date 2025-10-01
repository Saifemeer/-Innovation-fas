@extends('admin.main')
@section('main_container')

<div class="container">
    <h2>Add New Blog</h2>
    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Title:</label>
        <input type="text" name="title" class="form-control">

        <label>Category:</label>
        <input type="text" name="category" class="form-control">

        <label>Author:</label>
        <input type="text" name="author" class="form-control">

        <label>Image:</label>
        <input type="file" name="image" class="form-control">

        <label>Content:</label>
        <textarea name="content" rows="5" class="form-control"></textarea>

        <button type="submit" class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
