@extends('admin.main')
@section('main_container')

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Add New Portfolio Item</h6>
        </div>

        {{-- Show Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card-body">
            <form action="{{ route('admin.PortfolioItem.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Category -->
                <div class="form-group">
                    <label for="category_id">Select Category</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">-- Choose Category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Title -->
                <div class="form-group">
                    <label for="title">Portfolio Title</label>
                    <input type="text" name="title" id="title" class="form-control" required>
                </div>

                <!-- Slug -->
                <div class="form-group">
                    <label for="slug">Slug (optional)</label>
                    <input type="text" name="slug" id="slug" class="form-control" placeholder="Leave empty to auto-generate">
                </div>

                <!-- Image -->
                <div class="form-group">
                    <label for="image">Upload Image</label>
                    <input type="file" name="image" id="image" class="form-control-file" required>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" rows="4" class="form-control"></textarea>
                </div>

                <!-- Project URL -->
                <div class="form-group">
                    <label for="project_url">Project URL (optional)</label>
                    <input type="url" name="project_url" id="project_url" class="form-control" placeholder="https://example.com">
                </div>

                <button type="submit" class="btn btn-primary">Save Portfolio Item</button>
            </form>
        </div>
    </div>
</div>

@endsection
