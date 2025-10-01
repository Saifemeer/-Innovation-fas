@extends('admin.main')
@section('main_container')

<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="m-0 font-weight-bold text-primary">Portfolio Items</h6>
        <a href="{{ route('admin.PortfolioItem.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Add New
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle" id="portfolioTable" width="100%">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Slug</th>
                            <th>Project URL</th>
                            <th>Created</th>
                            <th style="min-width:120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @php
                                        $img = $item->image
                                            ? asset('storage/' . $item->image)
                                            : 'https://via.placeholder.com/80x60?text=No+Image';
                                    @endphp
                                    <img src="{{ $img }}" alt="{{ $item->title }}" class="rounded"
                                         style="width:80px;height:60px;object-fit:cover;">
                                </td>
                                <td>{{ $item->title }}</td>
                                <td>{{ optional($item->category)->name }}</td>
                                <td>{{ $item->slug }}</td>
                                <td>
                                    @if ($item->project_url)
                                        <a href="{{ $item->project_url }}" target="_blank" class="badge badge-info">
                                            Open
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $item->created_at?->format('d M, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.PortfolioItem.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.PortfolioItem.destroy', $item->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Slug</th>
                            <th>Project URL</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(function () {
        $('#portfolioTable').DataTable({
            pageLength: 10,
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: [1, 7] } // image + actions not sortable
            ]
        });
    });
</script>
@endpush