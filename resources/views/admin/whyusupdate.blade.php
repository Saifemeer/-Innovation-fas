@extends('admin.main')
@section('main_container')

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0 font-weight-bold text-primary">Edit Why Choose Us</h6>
      <a href="{{ route('admin.why-us.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>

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
      <form action="{{ route('admin.why-us.update', ['whyChooseUs' => $whyChooseUs->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="form-group">
          <label for="title">Title</label>
          <input
            type="text"
            name="title"
            id="title"
            class="form-control"
            value="{{ old('title', $whyChooseUs->title) }}"
            required
          >
        </div>

        <!-- Icon -->
        <div class="form-group">
          <label for="icon">Icon (FontAwesome class)</label>
          <input
            type="text"
            name="icon"
            id="icon"
            class="form-control"
            value="{{ old('icon', $whyChooseUs->icon) }}"
            placeholder="e.g. fas fa-file-alt"
            required
          >
          <small class="form-text text-muted">
            Example: <strong>fas fa-headset</strong>
          </small>
        </div>

        <!-- Short Description -->
        <div class="form-group">
          <label for="description">Description</label>
          <textarea
            name="short_description"
            id="description"
            rows="3"
            class="form-control"
            required
          >{{ old('short_description', $whyChooseUs->short_description) }}</textarea>
        </div>

        <!-- Is Active -->
        <div class="form-group form-check">
          <!-- ensures 0 sent when unchecked -->
          <input type="hidden" name="is_active" value="0">
          <input
            type="checkbox"
            name="is_active"
            id="is_active"
            class="form-check-input"
            value="1"
            {{ old('is_active', $whyChooseUs->is_active) ? 'checked' : '' }}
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
            class="form-control"
            value="{{ old('sort_order', $whyChooseUs->sort_order) }}"
          >
          <small class="form-text text-muted">Lower number appears first.</small>
        </div>

        <button type="submit" class="btn btn-primary">Update Feature</button>
      </form>
    </div>
  </div>
</div>

@endsection