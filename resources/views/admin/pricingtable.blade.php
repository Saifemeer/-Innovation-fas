@extends('admin.main')
@section('main_container')
<div class="container mt-5">
    <h2 class="mb-4 fw-bold">Pricing Plans</h2>

    {{-- Add New Button --}}
    <a href="{{ route('admin.pricing.create') }}" class="btn btn-primary mb-3">
        ➕ Add New
    </a>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Pricing Table --}}
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Monthly</th>
                        <th>Yearly</th>
                        <th>Features</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $plan)
                        <tr>
                            <td>{{ $plan->name }}</td>
                            <td>${{ $plan->monthly_price }}</td>
                            <td>${{ $plan->yearly_price }}</td>
                            <td>
                                @php
                               $features = json_decode($plan->features, true); // true => associative array
                                @endphp

                               <ul class="mb-0 ps-3">
                                @foreach($features as $f)
                                      <li>{{ $f }}</li>
                                 @endforeach
                             </ul>
                            </td>
                            <td>
                                @if($plan->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.pricing.edit', $plan) }}" class="btn btn-sm btn-warning">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('admin.pricing.destroy', $plan) }}" method="POST" onsubmit="return confirm('Delete this plan?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">🗑️ Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No plans found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $plans->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
