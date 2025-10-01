@extends('admin.main')
@section('main_container')

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Add New why choose us</h6>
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
        <form action="{{ route('admin.why-us.store') }}" method="POST">
            @csrf

            <!-- Title -->
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Experience" required>
            </div>

            <!-- Icon -->
            <div class="form-group">
                <label for="icon">Icon (FontAwesome class)</label>
                <input type="text" name="icon" id="icon" class="form-control" placeholder="e.g. fas fa-file-alt" required>
                <small class="form-text text-muted">Find icons on <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a>. Example: <strong>fas fa-headset</strong></small>
            </div>

            <!-- Short Description -->
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="short_description" id="description" rows="3" class="form-control" placeholder="e.g. Over a decade of expertise in delivering cutting-edge solutions." required></textarea>
            </div>

            <!-- Is Active -->
            <div class="form-group form-check">
                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" checked>
                <label for="is_active" class="form-check-label">Active</label>
            </div>

            <!-- Sort Order -->
            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" name="sort_order" id="sort_order" class="form-control" value="0">
                <small class="form-text text-muted">Features with a lower number will appear first.</small>
            </div>

            <button type="Submit" class="btn btn-primary">Save Feature</button>
        </form>
    </div>
</div>
    </div>
</div>

@endsection
