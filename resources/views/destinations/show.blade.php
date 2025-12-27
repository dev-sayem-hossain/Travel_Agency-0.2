@extends('layouts.app')

@section('title', $destination->name . ' - Travel Agency')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <img src="{{ $destination->image ? asset('storage/' . $destination->image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1200' }}" class="img-fluid rounded" alt="{{ $destination->name }}" style="max-height: 400px; width: 100%; object-fit: cover;">
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <h1 class="display-4 fw-bold mb-3">{{ $destination->name }}</h1>
            <p class="lead text-muted mb-4">{{ $destination->country }} • {{ $destination->continent }}</p>
            <div class="mb-4">
                <p>{!! nl2br(e($destination->description)) !!}</p>
            </div>
        </div>
    </div>

    @if($destination->tourPackages->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Available Packages</h3>
            <div class="row g-4">
                @foreach($destination->tourPackages as $package)
                <div class="col-md-4">
                    <div class="card package-card">
                        <img src="{{ $package->main_image ? asset('storage/' . $package->main_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" class="card-img-top package-image" alt="{{ $package->title }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $package->title }}</h5>
                            <p class="text-primary fw-bold mb-2">${{ number_format($package->price) }}</p>
                            <a href="{{ route('packages.show', $package->slug) }}" class="btn btn-primary btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection


