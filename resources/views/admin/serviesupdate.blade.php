@extends('admin.main')
@section('main_container')

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Edit Service</h6>
            <a href="{{ route('admin.servies.index') }}" class="btn btn-sm btn-secondary">Back</a>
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
            <form action="{{ route('admin.servies.update', $service) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="form-group">
                    <label for="title">Service Title</label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $service->title) }}"
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Slug -->
                {{-- <div class="form-group">
                    <label for="slug">Slug</label>
                    <input
                        type="text"
                        name="slug"
                        id="slug"
                        class="form-control @error('slug') is-invalid @enderror"
                        value="{{ old('slug', $service->slug) }}"
                        required
                    >
                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> --}}

                <!-- Icon -->
                <div class="form-group">
                    <label for="icon">Icon (FontAwesome class)</label>
                    <input
                        type="text"
                        name="icon"
                        id="icon"
                        class="form-control @error('icon') is-invalid @enderror"
                        value="{{ old('icon', $service->icon) }}"
                        placeholder="e.g. fas fa-code"
                    >
                    @error('icon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Short Description -->
                <div class="form-group">
                    <label for="short_description">Short Description</label>
                    <textarea
                        name="short_description"
                        id="short_description"
                        rows="3"
                        class="form-control @error('short_description') is-invalid @enderror"
                    >{{ old('short_description', $service->short_description) }}</textarea>
                    @error('short_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Button Text -->
                {{-- <div class="form-group">
                    <label for="button_text">Button Text</label>
                    <input
                        type="text"
                        name="button_text"
                        id="button_text"
                        class="form-control @error('button_text') is-invalid @enderror"
                        value="{{ old('button_text', $service->button_text) }}"
                        placeholder="Explore"
                    >
                    @error('button_text')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> --}}

                <!-- Button URL -->
                {{-- <div class="form-group">
                    <label for="button_url">Button URL</label>
                    <input
                        type="text"
                        name="button_url"
                        id="button_url"
                        class="form-control @error('button_url') is-invalid @enderror"
                        value="{{ old('button_url', $service->button_url) }}"
                        placeholder="/services/custom-web-development"
                    >
                    @error('button_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> --}}

                <!-- Is Active -->
                <div class="form-group form-check">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        class="form-check-input"
                        {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                    >
                    <label for="is_active" class="form-check-label">Active</label>
                </div>

                <!-- Sort Order -->
                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input
                        type="number"
                        name="sort_order"
                        id="sort_order"
                        class="form-control @error('sort_order') is-invalid @enderror"
                        value="{{ old('sort_order', $service->sort_order ?? 0) }}"
                        min="0"
                    >
                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Service</button>
            </form>
        </div>
    </div>
</div>

{{-- Optional: Auto-generate slug from title (only if slug not manually edited) --}}
@push('scripts')
<script>
    (function() {
        const title = document.getElementById('title');
        const slug = document.getElementById('slug');
        let slugTouched = false;

        if (!title || !slug) return;

        slug.addEventListener('input', () => slugTouched = true);

        function slugify(text) {
            return text
                .toString()
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/--+/g, '-');
        }

        title.addEventListener('input', function() {
            if (!slugTouched || !slug.value.trim()) {
                slug.value = slugify(this.value);
            }
        });
    })();
</script>
@endpush

@endsection