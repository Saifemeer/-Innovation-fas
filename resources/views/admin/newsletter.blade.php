@extends('admin.main')

@section('main_container')
<div class="container mt-4">
    <h1 class="h3 mb-4">📧 Newsletter Subscribers</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Export Buttons --}}
    <div class="mb-3">
        <a href="{{ route('admin.newsletter.export.csv') }}" class="btn btn-primary btn-sm me-2">
            <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
        </a>
        <a href="{{ route('admin.newsletter.export.excel') }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Subscribed At</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscribers as $sub)
                        <tr>
                            <td>{{ $sub->id }}</td>
                            <td>{{ $sub->email }}</td>
                            <td>{{ $sub->created_at->format('d M Y, h:i A') }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin.Newsletter.destroy', $sub->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this subscriber?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No subscribers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $subscribers->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
