@extends('admin.main')
@section('main_container')

<div class="container mt-5">
    <h2 class="mb-4 fw-bold">Add New Statistic</h2>

    {{-- Error Messages --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('admin.statistics.store') }}" method="POST">
                @csrf

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                {{-- Icon --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Icon (FontAwesome class)</label>
                    <input type="text" name="icon" class="form-control" placeholder="fas fa-users" required>
                    <small class="text-muted">Example: <code>fas fa-users</code>, <code>fas fa-chart-line</code></small>
                </div>

                {{-- Value --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Value</label>
                    <input type="number" name="value" class="form-control" required>
                </div>

                {{-- Unit --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Unit (optional)</label>
                    <input type="text" name="unit" class="form-control" placeholder="+ / k+">
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn btn-primary">💾 Save Statistic</button>
            </form>
        </div>
    </div>
</div>

@endsection
