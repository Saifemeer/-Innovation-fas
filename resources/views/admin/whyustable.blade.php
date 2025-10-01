@extends('admin.main')
@section('main_container')

<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Why Choose Us Features</h1>
    <p class="mb-4">Here you can manage the features listed in the "Why Choose Us" section of your website.</p>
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
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Features List</h6>
            <a href="{{ route('admin.why-us.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add New Feature
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $feature)
                        <tr>
                            <td class="text-center">{{ $feature->sort_order }}</td>
                            <td class="text-center">
                                <i class="{{ $feature->icon }} fa-2x" title="{{ $feature->icon }}"></i>
                            </td>
                            <td>{{ $feature->title }}</td>
                            <td>{{ $feature->short_description }}</td>
                            <td class="text-center">
                                @if($feature->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <!-- Edit Button -->
                               <a href="{{ route('admin.why-us.edit', ['whyChooseUs' => $feature->id]) }}" class="btn btn-warning btn-sm mr-2" title="Edit"> <i class="fas fa-edit"></i> </a>

                                <!-- Delete Button (using a form for security) -->
                   <form action="{{ route('admin.why-us.destroy', ['whyChooseUs' => $feature->id]) }}"
      method="POST"
      class="d-inline"
      onsubmit="return confirm('Kya aap is item ko delete karna chahte hain? Ye action undo nahi ho sakta.')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm">
        <i class="fas fa-trash"></i>
    </button>
</form>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No features found. <a href="{{route('admin.why-us.create')}}">Add one now!</a></td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection