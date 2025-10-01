@extends('admin.main')
@section('main_container')
<div class="container mt-5">
    <h2 class="fw-bold mb-4">All Blogs</h2>

    @if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('admin.blogs.create') }}" 
           class="btn btn-primary">
           ➕ Add New Blog
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Date</th>
                        <th>Content</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                    <tr>
                        <td>{{ $blog->title }}</td>
                        <td>{{ $blog->category }}</td>
                        <td>{{ $blog->author }}</td>
                        <td>{{ $blog->created_at->format('d M Y') }}</td>
                        <td>{{ Str::limit($blog->content, 50, '...') }}</td>
                        <td>
                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" 
                               class="btn btn-sm btn-warning">✏️ Edit</a>

                            <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this blog?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">🗑️ Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No blogs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
