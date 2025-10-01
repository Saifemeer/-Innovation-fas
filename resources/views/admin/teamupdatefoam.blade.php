@extends('admin.main')
@section('main_container')

<div class="container">
    <h2>Edit Team Member</h2>
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger mt-2">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form action="{{ route('admin.team.update', $member->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $member->name) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $member->title) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $member->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Social Link (optional)</label>
            <input type="url" name="social_link" value="{{ old('social_link', $member->social_link) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">

            @if($member->image)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $member->image) }}" alt="" style="width:120px;height:120px;object-fit:cover">
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label>Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order) }}" class="form-control">
        </div>

        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" checked>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
