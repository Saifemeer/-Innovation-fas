@extends('admin.main')
@section('main_container')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>FAQs</h4>
    <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary btn-sm">Add New</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>#</th><th>Question</th><th>Answer</th><th>Order</th><th>Active</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($faqs as $faq)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $faq->question }}</td>
          <td>{{ Str::limit($faq->answer, 60) }}</td>
          <td>{{ $faq->sort_order }}</td>
          <td>{{ $faq->is_active ? 'Yes' : 'No' }}</td>
          <td>
            <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-sm btn-info">Edit</a>
            <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" style="display:inline">
              @csrf @method('DELETE')
              <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">No FAQs found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $faqs->links() }}
  </div>
</div>
@endsection
