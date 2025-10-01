@extends('admin.main')
@section('main_container')
<div class="container">
  <h4>Edit FAQ</h4>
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

  <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label>Question</label>
      <input type="text" name="question" value="{{ old('question', $faq->question) }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Answer</label>
      <textarea name="answer" rows="4" class="form-control" required>{{ old('answer', $faq->answer) }}</textarea>
    </div>

    <div class="mb-3">
      <label>Sort Order</label>
      <input type="number" name="sort_order" value="{{ old('sort_order', $faq->sort_order) }}" class="form-control">
    </div>

    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" checked>
    
    <button class="btn btn-primary">Update</button>
  </form>
</div>
@endsection
