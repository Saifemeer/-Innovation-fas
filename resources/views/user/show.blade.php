@extends('user.main')
@section('main_container')

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h4 class="m-0 font-weight-bold text-primary">{{ $service->title }}</h4>
        </div>
        <div class="card-body">
            <div class="mb-3">
                @if($service->icon)
                    <i class="{{ $service->icon }} fa-2x text-primary"></i>
                @endif
            </div>

            <p><strong>Slug:</strong> {{ $service->slug }}</p>

            @if($service->short_description)
                <p><strong>Description:</strong> {{ $service->short_description }}</p>
            @endif

            @if($service->button_text && $service->button_url)
                <a href="{{ $service->button_url }}" class="btn btn-primary" target="_blank">
                    {{ $service->button_text }} <i class="fas fa-arrow-right"></i>
                </a>
            @endif

            <hr>
            <p><strong>Status:</strong> 
                @if($service->is_active) 
                    <span class="badge badge-success">Active</span> 
                @else 
                    <span class="badge badge-danger">Inactive</span> 
                @endif
            </p>

            <p><strong>Sort Order:</strong> {{ $service->sort_order }}</p>
            <p><strong>Created At:</strong> {{ $service->created_at->format('d M Y') }}</p>
        </div>
    </div>
</div>

@endsection
