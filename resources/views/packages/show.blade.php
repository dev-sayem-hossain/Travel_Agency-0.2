@extends('layouts.app')

@section('title', $package->title . ' - Travel Agency')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <!-- Main Image -->
            <img src="{{ $package->main_image ? asset('storage/' . $package->main_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800' }}" class="img-fluid rounded mb-4" alt="{{ $package->title }}">

            <!-- Gallery -->
            @if($package->images->count() > 0)
            <div class="row g-2 mb-4">
                @foreach($package->images as $image)
                <div class="col-md-3">
                    <img src="{{ asset('storage/' . $image->image_path) }}" class="img-fluid rounded" alt="Gallery Image">
                </div>
                @endforeach
            </div>
            @endif

            <h1 class="display-5 fw-bold mb-3">{{ $package->title }}</h1>
            <p class="lead text-muted mb-4">{{ $package->short_description }}</p>

            <div class="mb-4">
                <span class="badge bg-primary me-2">{{ $package->destination->name }}</span>
                <span class="badge bg-secondary me-2">{{ $package->duration_days }} Days</span>
                <span class="badge bg-info">{{ $package->difficulty_level }}</span>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Description</h5>
                    <p class="card-text">{!! nl2br(e($package->description)) !!}</p>
                </div>
            </div>

            @if($package->highlights)
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Highlights</h5>
                    <ul class="list-unstyled">
                        @foreach($package->highlights as $highlight)
                        <li class="mb-2">✓ {{ $highlight }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <!-- Itinerary -->
            @if($package->itineraries->count() > 0)
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Itinerary</h5>
                    @foreach($package->itineraries as $itinerary)
                    <div class="mb-4 pb-4 border-bottom">
                        <h6>Day {{ $itinerary->day_number }}: {{ $itinerary->title }}</h6>
                        <p class="text-muted">{{ $itinerary->description }}</p>
                        @if($itinerary->activities)
                        <p><strong>Activities:</strong> {{ $itinerary->activities }}</p>
                        @endif
                        @if($itinerary->accommodation)
                        <p><strong>Accommodation:</strong> {{ $itinerary->accommodation }}</p>
                        @endif
                        @if($itinerary->meals)
                        <p><strong>Meals:</strong> {{ $itinerary->meals }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($package->inclusions)
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Inclusions</h5>
                    <ul>
                        @foreach($package->inclusions as $inclusion)
                        <li>{{ $inclusion }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            @if($package->exclusions)
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Exclusions</h5>
                    <ul>
                        @foreach($package->exclusions as $exclusion)
                        <li>{{ $exclusion }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>

        <!-- Booking Sidebar -->
        <div class="col-md-4">
            <div class="card sticky-top" style="top: 100px;">
                <div class="card-body">
                    <h4 class="fw-bold mb-3">Book This Package</h4>
                    <div class="mb-3">
                        <span class="display-6 fw-bold text-primary">${{ number_format($package->price) }}</span>
                        <small class="text-muted d-block">per person</small>
                    </div>
                    <div class="mb-3">
                        <p class="mb-1"><strong>Duration:</strong> {{ $package->duration_days }} Days</p>
                        <p class="mb-1"><strong>Max People:</strong> {{ $package->max_people }}</p>
                        <p class="mb-0"><strong>Difficulty:</strong> {{ $package->difficulty_level }}</p>
                    </div>
                    @auth
                        <a href="{{ route('bookings.create', $package->id) }}" class="btn btn-primary btn-lg w-100">Book Now</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100">Login to Book</a>
                    @endauth
                </div>
            </div>

            <!-- Testimonials -->
            @if($package->testimonials->count() > 0)
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">Reviews</h5>
                    @foreach($package->testimonials->take(3) as $testimonial)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="star-rating mb-2">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                                ⭐
                            @endfor
                        </div>
                        <p class="small">"{{ Str::limit($testimonial->testimonial, 100) }}"</p>
                        <small class="text-muted">- {{ $testimonial->name }}</small>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Related Packages -->
    @if($relatedPackages->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Related Packages</h3>
            <div class="row g-4">
                @foreach($relatedPackages as $related)
                <div class="col-md-3">
                    <div class="card package-card">
                        <img src="{{ $related->main_image ? asset('storage/' . $related->main_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" class="card-img-top package-image" alt="{{ $related->title }}">
                        <div class="card-body">
                            <h6 class="card-title">{{ $related->title }}</h6>
                            <p class="text-primary fw-bold mb-2">${{ number_format($related->price) }}</p>
                            <a href="{{ route('packages.show', $related->slug) }}" class="btn btn-sm btn-primary">View Details</a>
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


