@extends('admin.main')
@section('main_container')

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Edit Statistic</h6>
            <a href="{{ route('admin.statistics.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.statistics.update', $statistic->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $statistic->title) }}" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label for="icon">Icon (FontAwesome class)</label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', $statistic->icon) }}" class="form-control" required>
                    <small class="form-text text-muted">Example: <code>fas fa-user</code></small>
                </div>

                <div class="form-group mb-3">
                    <label for="value">Value</label>
                    <input type="number" id="value" name="value" value="{{ old('value', $statistic->value) }}" class="form-control" required>
                </div>

                <div class="form-group mb-4">
                    <label for="unit">Unit (optional)</label>
                    <input type="text" id="unit" name="unit" value="{{ old('unit', $statistic->unit) }}" class="form-control" placeholder="+ / k+">
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.statistics.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
