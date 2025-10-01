@extends('admin.main')
@section('main_container')
<div class="container mt-5">
    <h2 class="mb-4 fw-bold">Edit Pricing Plan</h2>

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

    {{-- Form --}}
    <div class="card shadow">
        <div class="card-body">
           <form action="{{ route('admin.pricing.store') }}" method="POST">
    @csrf

    {{-- Plan Name --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Plan Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter plan name" required>
    </div>

    {{-- Monthly & Yearly --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Monthly Price</label>
            <input type="number" step="0.01" name="monthly_price" class="form-control" placeholder="Monthly price" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Yearly Price</label>
            <input type="number" step="0.01" name="yearly_price" class="form-control" placeholder="Yearly price">
        </div>
    </div>

    {{-- Features --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Features</label>
        <div id="features-wrapper">
            <div class="input-group mb-2 feature-item">
                <input type="text" name="features[]" class="form-control" placeholder="Feature 1" required>
                <button class="btn btn-danger remove-feature" type="button">❌</button>
            </div>
        </div>
        <button type="button" class="btn btn-secondary" id="add-feature">➕ Add Feature</button>
    </div>

    {{-- Active --}}
    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" checked>
        <label for="is_active" class="form-check-label fw-semibold">Active</label>
    </div>

    {{-- Sort Order --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="0">
    </div>

    {{-- Submit --}}
    <button type="submit" class="btn btn-primary">💾 Add Plan</button>
</form>

{{-- JS for adding/removing features --}}
<script>
document.getElementById('add-feature').addEventListener('click', function() {
    let wrapper = document.getElementById('features-wrapper');
    let newFeature = document.createElement('div');
    newFeature.classList.add('input-group', 'mb-2', 'feature-item');
    newFeature.innerHTML = `
        <input type="text" name="features[]" class="form-control" placeholder="New feature" required>
        <button class="btn btn-danger remove-feature" type="button">❌</button>
    `;
    wrapper.appendChild(newFeature);
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-feature')) {
        e.target.closest('.feature-item').remove();
    }
});
</script>

        </div>
    </div>
</div>

{{-- Dynamic Features JS --}}
<script>
    document.getElementById('add-feature').addEventListener('click', function () {
        let wrapper = document.getElementById('features-wrapper');
        let newInput = document.createElement('div');
        newInput.classList.add('input-group', 'mb-2', 'feature-item');
        newInput.innerHTML = `
            <input type="text" name="features[]" class="form-control" placeholder="Feature" required>
            <button class="btn btn-danger remove-feature" type="button">❌</button>
        `;
        wrapper.appendChild(newInput);
    });

    document.addEventListener('click', function (e) {
        if(e.target && e.target.classList.contains('remove-feature')){
            e.target.closest('.feature-item').remove();
        }
    });
</script>
@endsection
