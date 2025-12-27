@extends('layouts.app')

@section('title', 'Destinations - Travel Agency')

@section('content')
<div class="container py-5">
    <h1 class="display-4 fw-bold mb-4">Explore Destinations</h1>
    <div class="row g-4">
        @foreach($destinations as $destination)
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="card destination-card">
                <img src="{{ $destination->image ? asset('storage/' . $destination->image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" alt="{{ $destination->name }}" class="img-fluid w-100 h-100" style="object-fit: cover;">
                <div class="destination-overlay">
                    <h4 class="fw-bold">{{ $destination->name }}</h4>
                    <p class="mb-2">{{ $destination->country }} • {{ $destination->continent }}</p>
                    <p class="small mb-3">{{ Str::limit($destination->description, 100) }}</p>
                    <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-light btn-sm">Explore</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection


