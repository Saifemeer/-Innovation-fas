@extends('admin.main')
@section('main_container')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="m-0">Footer Settings</h4>
        <a href="{{ route('admin.footer.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New
        </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Brand</th>
                        <th>Tagline</th>
                        <th>Phone / Email</th>
                        {{-- <th>Logo</th> --}}
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($footers as $f)
                        <tr>
                            <td>{{ $loop->iteration + ($footers->currentPage()-1)*$footers->perPage() }}</td>
                            <td>{{ $f->brand_name }}</td>
                            <td>{{ $f->tagline }}</td>
                            <td>
                                <div>{{ $f->phone }}</div>
                                <div>{{ $f->email }}</div>
                            </td>
                            {{-- <td style="width:100px">
                                @if($f->logo)
                                  <img src="{{ asset('storage/'.$f->logo) }}" alt="" style="width:80px;height:50px;object-fit:cover;border-radius:4px">
                                @endif
                            </td> --}}
                            <td>{{ $f->is_active ? 'Yes' : 'No' }}</td>
                            <td style="width:160px">
                                <a href="{{ route('admin.footer.edit', $f->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.footer.destroy', $f->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this footer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">No footer entries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $footers->links() }}
    </div>
</div>
@endsection
