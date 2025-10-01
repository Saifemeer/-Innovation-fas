@extends('admin.main')
@section('main_container')

{{-- Messages --}}
@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

@if (session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow mb-4">
 
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">All Services</h6>
    <span class="text-muted small">Total: {{ $services->count() }}</span>
    <a href="{{ route('admin.servies.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add Service
        </a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="thead-light">
          <tr>
            <th>#</th>
            <th>Title</th>
            {{-- <th>Slug</th> --}}
            <th>Icon</th>
            <th>Short Description</th>
            {{-- <th>Button</th> --}}
            <th>Status</th>
            <th>Sort</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($services as $service)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $service->title }}</td>
              {{-- <td><code>{{ $service->slug }}</code></td> --}}
              <td>
                @if($service->icon)
                  <i class="{{ $service->icon }} mr-1"></i>
                  <small class="text-muted d-block">{{ $service->icon }}</small>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              <td style="max-width: 280px;">
                {{ \Illuminate\Support\Str::limit($service->short_description, 80) }}
              </td>
              {{-- <td>
                @if($service->button_url)
                  <a href="{{ $service->button_url }}" target="_blank" rel="noopener">
                    {{ $service->button_text ?: $service->button_url }}
                  </a>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td> --}}
              <td>
                @if($service->is_active)
                  <span class="badge badge-success">Active</span>
                @else
                  <span class="badge badge-secondary">Inactive</span>
                @endif
              </td>
              <td>{{ $service->sort_order }}</td>
              <td>{{ optional($service->created_at)->format('Y-m-d') }}</td>
              <td>
                <a href="{{ route('admin.servies.edit', $service->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.servies.destroy', $service->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this service?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="10" class="text-center text-muted">No services found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Agar pagination use karni ho to controller me ->paginate(10) karein aur yahan links() dikhayein --}}
    {{-- {{ $services->links() }} --}}
  </div>
</div>
@endsection
