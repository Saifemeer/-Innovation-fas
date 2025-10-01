@extends('admin.main')
@section('main_container')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4 fw-bold">Edit Blog</h2>

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>⚠️ {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Title --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title</label>
                            <input type="text" name="title" value="{{ old('title', $blog->title) }}" 
                                   class="form-control" required>
                        </div>

                        {{-- Category + Author --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Category</label>
                                <input type="text" name="category" value="{{ old('category', $blog->category) }}" 
                                       class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Author</label>
                                <input type="text" name="author" value="{{ old('author', $blog->author) }}" 
                                       class="form-control" required>
                            </div>
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Image</label>
                            @if($blog->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/'.$blog->image) }}" alt="Blog Image" class="img-thumbnail" style="width: 150px;">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control">
                        </div>

                        {{-- Content --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Content</label>
                            <textarea name="content" rows="5" class="form-control" required>{{ old('content', $blog->content) }}</textarea>
                        </div>

                        {{-- Button --}}
                        <button type="submit" class="btn btn-primary w-100">Update Blog</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
