@extends('admin.main')
@section('main_container')

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Edit Category</h6>
            <a href="{{ route('admin.PortfolioCategory.index') }}" class="btn btn-sm btn-secondary">Back to List</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger m-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card-body">
            <form action="{{ route('admin.PortfolioCategory.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name', $category->name) }}"
                        placeholder="e.g. Design"
                        required
                    >
                </div>

                <!-- Slug (optional) -->
                <div class="form-group">
                    <label for="slug">Slug (optional)</label>
                    <input
                        type="text"
                        name="slug"
                        id="slug"
                        class="form-control"
                        value="{{ old('slug', $category->slug) }}"
                        placeholder="auto-generated if left blank"
                    >
                    <small class="form-text text-muted">
                        Agar blank chhodegae to slug name se auto-generate ho jayega.
                    </small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.PortfolioCategory.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
