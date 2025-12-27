@extends('layouts.app')

@section('title', 'Home - Travel Agency')
@section('description', 'Discover amazing travel destinations and book your dream vacation')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-3 fw-bold mb-4">Discover Your Next Adventure</h1>
                <p class="lead mb-4" style="font-size: 1.25rem; line-height: 1.8;">Explore breathtaking destinations, create unforgettable memories, and experience the world like never before. Your journey of a lifetime starts here.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('packages.index') }}" class="btn btn-light btn-lg px-5 py-3">Explore Packages</a>
                    <a href="{{ route('destinations.index') }}" class="btn btn-outline-light btn-lg px-5 py-3">View Destinations</a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800" alt="Travel" class="img-fluid rounded shadow-lg" style="border-radius: 20px !important;">
            </div>
        </div>
    </div>
</section>

<!-- Featured Packages -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Featured Tour Packages</h2>
        <div class="row g-4">
            @foreach($featuredPackages as $package)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="card package-card h-100">
                    <img src="{{ $package->main_image ? asset('storage/' . $package->main_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" class="card-img-top package-image" alt="{{ $package->title }}">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $package->destination->name }}</span>
                        <h5 class="card-title">{{ $package->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($package->short_description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-primary fs-4">${{ number_format($package->price) }}</span>
                                <small class="text-muted d-block">{{ $package->duration_days }} Days</small>
                            </div>
                            <a href="{{ route('packages.show', $package->slug) }}" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('packages.index') }}" class="btn btn-outline-primary btn-lg">View All Packages</a>
        </div>
    </div>
</section>

<!-- Featured Destinations -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Popular Destinations</h2>
        <div class="row g-4">
            @foreach($featuredDestinations as $destination)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="destination-card">
                    <img src="{{ $destination->image ? asset('storage/' . $destination->image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" alt="{{ $destination->name }}" class="img-fluid w-100 h-100" style="object-fit: cover;">
                    <div class="destination-overlay">
                        <h4 class="fw-bold">{{ $destination->name }}</h4>
                        <p class="mb-2">{{ $destination->country }}</p>
                        <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-light btn-sm">Explore</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">What Our Customers Say</h2>
        <div class="row g-4">
            @foreach($testimonials as $testimonial)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="testimonial-card">
                    <div class="star-rating mb-3">
                        @for($i = 0; $i < $testimonial->rating; $i++)
                            ⭐
                        @endfor
                    </div>
                    <p class="mb-3">"{{ Str::limit($testimonial->testimonial, 150) }}"</p>
                    <div class="d-flex align-items-center">
                        <img src="{{ $testimonial->image ? asset('storage/' . $testimonial->image) : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial->name) }}" alt="{{ $testimonial->name }}" class="rounded-circle me-3" width="50" height="50">
                        <div>
                            <strong>{{ $testimonial->name }}</strong>
                            <small class="d-block text-muted">{{ $testimonial->designation }}</small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Recent Blog Posts -->
@if($recentBlogs->count() > 0)
<section class="py-5">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Latest Travel Tips</h2>
        <div class="row g-4">
            @foreach($recentBlogs as $blog)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="card h-100">
                    <img src="{{ $blog->featured_image ? asset('storage/' . $blog->featured_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" class="card-img-top" alt="{{ $blog->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $blog->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($blog->excerpt, 100) }}</p>
                        <a href="{{ route('blog.show', $blog->slug) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection


