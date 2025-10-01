@extends('admin.main')
@section('main_container')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Team Members</h4>
    <a href="{{ route('admin.team.create') }}" class="btn btn-primary btn-sm">Add New</a>
  </div>

  {{-- Success / Error Messages --}}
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

  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Title</th>
          <th>Description</th>   {{-- ✅ New Column --}}
          <th>Image</th>
          <th>Order</th>
          <th>Active</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($members as $member)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $member->name }}</td>
          <td>{{ $member->title }}</td>
          <td>{{ Str::limit($member->description, 50) }}</td> {{-- ✅ Description show with limit --}}
          <td>
            @if($member->image)
              <img src="{{ asset('storage/' . $member->image) }}" 
                   alt="" 
                   style="width:60px; height:60px; object-fit:cover; border-radius:6px;">
            @endif
          </td>
          <td>{{ $member->sort_order }}</td>
          <td>{{ $member->is_active ? 'Yes' : 'No' }}</td>
          <td>
            <a href="{{ route('admin.team.edit', $member->id) }}" class="btn btn-sm btn-info">Edit</a>
            <form action="{{ route('admin.team.update', $member->id) }}" method="POST" style="display:inline">
              @csrf
              @method('DELETE')
              <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-center">No team members</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $members->links() }}
  </div>
</div>
@endsection
