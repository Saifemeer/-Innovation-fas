@extends('admin.main')
@section('main_container')

<div class="container">
  <h4>Add New FAQ</h4>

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

  <form action="{{ route('admin.faqs.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label for="question">Question</label>
      <input type="text" id="question" name="question" value="{{ old('question') }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="answer">Answer</label>
      <textarea id="answer" name="answer" rows="4" class="form-control" required>{{ old('answer') }}</textarea>
    </div>

    <div class="mb-3">
      <label for="sort_order">Sort Order</label>
      <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order') }}" class="form-control">
    </div>

    <div class="form-check mb-3">
      <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" checked>
      <label class="form-check-label" for="is_active">Active</label>
    </div>

    <button type="submit" class="btn btn-success">Save FAQ</button>
    <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>

@endsection
