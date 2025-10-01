@extends('admin.main')
@section('main_container')

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                {{ isset($item) ? 'Update Portfolio Item' : 'Add New Portfolio Item' }}
            </h6>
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
            <form 
                action="{{ isset($item) ? route('admin.PortfolioItem.update', $item->id) : route('admin.PortfolioItem.store') }}" 
                method="POST" 
                enctype="multipart/form-data"
            >
                @csrf
                @if(isset($item))
                    @method('PUT')
                @endif

                <!-- Category -->
                <div class="form-group">
                    <label for="category_id">Select Category</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">-- Choose Category --</option>
                        @foreach ($categories as $category)
                            <option 
                                value="{{ $category->id }}" 
                                {{ (old('category_id') ?? ($item->category_id ?? '')) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Title -->
                <div class="form-group">
                    <label for="title">Portfolio Title</label>
                    <input 
                        type="text" 
                        name="title" 
                        id="title" 
                        class="form-control" 
                        value="{{ old('title') ?? ($item->title ?? '') }}" 
                        required
                    >
                </div>

                <!-- Slug -->
                <div class="form-group">
                    <label for="slug">Slug (optional)</label>
                    <input 
                        type="text" 
                        name="slug" 
                        id="slug" 
                        class="form-control" 
                        placeholder="Leave empty to auto-generate" 
                        value="{{ old('slug') ?? ($item->slug ?? '') }}"
                    >
                </div>

                <!-- Image -->
                <div class="form-group">
                    <label for="image">Upload Image {{ isset($item) ? '(leave empty to keep current)' : '' }}</label>
                    <input 
                        type="file" 
                        name="image" 
                        id="image" 
                        class="form-control-file" 
                        {{ isset($item) ? '' : 'required' }}
                    >
                    @if(isset($item) && $item->image)
                        <div class="mt-2">
                            <img 
                                src="{{ asset('storage/' . $item->image) }}" 
                                alt="{{ $item->title }}" 
                                style="max-width: 150px; max-height: 100px; object-fit: cover;"
                            >
                        </div>
                    @endif
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea 
                        name="description" 
                        id="description" 
                        rows="4" 
                        class="form-control"
                    >{{ old('description') ?? ($item->description ?? '') }}</textarea>
                </div>

                <!-- Project URL -->
                <div class="form-group">
                    <label for="project_url">Project URL (optional)</label>
                    <input 
                        type="url" 
                        name="project_url" 
                        id="project_url" 
                        class="form-control" 
                        placeholder="https://example.com" 
                        value="{{ old('project_url') ?? ($item->project_url ?? '') }}"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    {{ isset($item) ? 'Update Portfolio Item' : 'Save Portfolio Item' }}
                </button>
            </form>
        </div>
    </div>
</div>

@endsection