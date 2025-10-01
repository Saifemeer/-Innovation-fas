@extends('admin.main')
@section('main_container')
<div class="container">
    <h4>Add Footer</h4>

    @if ($errors->any())
      <div class="alert alert-danger">
         <ul class="mb-0">
            @foreach ($errors->all() as $err)
               <li>{{ $err }}</li>
            @endforeach
         </ul>
      </div>
    @endif

    <form action="{{ route('admin.footer.store') }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf

        <div class="mb-3">
            <label>Brand Name</label>
            <input type="text" name="brand_name" value="{{ old('brand_name') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tagline</label>
            <input type="text" name="tagline" value="{{ old('tagline') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>About (short)</label>
            <textarea name="about" class="form-control" rows="3">{{ old('about') }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control">
            </div>
        </div>
{{-- 
        <div class="mb-3">
            <label>Logo</label>
            <input type="file" name="logo" class="form-control">
        </div> --}}

        <div class="row">
            <div class="col-md-6 mb-3">
               <label>Facebook</label>
               <input type="url" name="facebook" value="{{ old('facebook') }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
               <label>Twitter</label>
               <input type="url" name="twitter" value="{{ old('twitter') }}" class="form-control">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
               <label>Instagram</label>
               <input type="url" name="instagram" value="{{ old('instagram') }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
               <label>LinkedIn</label>
               <input type="url" name="linkedin" value="{{ old('linkedin') }}" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label>Copyright</label>
            <input type="text" name="copyright" value="{{ old('copyright') }}" class="form-control">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" checked>
            <label class="form-check-label" for="is_active">Active</label>
        </div>

        <div class="mb-3">
            <label>Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="form-control">
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
