@extends('layouts.app')

@section('title', 'Tour Packages - Travel Agency')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="display-4 fw-bold mb-3">Tour Packages</h1>
            <p class="lead text-muted">Discover our amazing travel packages</p>
        </div>
    </div>

    <div class="row">
        <!-- Filters -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Filters</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('packages.index') }}">
                        <div class="mb-3">
                            <label class="form-label">Destination</label>
                            <select name="destination" class="form-select">
                                <option value="">All Destinations</option>
                                @foreach($destinations as $dest)
                                    <option value="{{ $dest->id }}" {{ request('destination') == $dest->id ? 'selected' : '' }}>
                                        {{ $dest->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price Range</label>
                            <input type="number" name="price_min" class="form-control mb-2" placeholder="Min Price" value="{{ request('price_min') }}">
                            <input type="number" name="price_max" class="form-control" placeholder="Max Price" value="{{ request('price_max') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Duration (Days)</label>
                            <input type="number" name="duration" class="form-control" placeholder="Max Days" value="{{ request('duration') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Difficulty</label>
                            <select name="difficulty" class="form-select">
                                <option value="">All Levels</option>
                                <option value="Easy" {{ request('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                                <option value="Moderate" {{ request('difficulty') == 'Moderate' ? 'selected' : '' }}>Moderate</option>
                                <option value="Hard" {{ request('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sort By</label>
                            <select name="sort" class="form-select">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="duration" {{ request('sort') == 'duration' ? 'selected' : '' }}>Duration</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                        <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary w-100 mt-2">Reset</a>
                    </form>
                </div>
            </div>
        </div>

        <!-- Packages List -->
        <div class="col-md-9">
            <div class="row g-4">
                @forelse($packages as $package)
                <div class="col-md-6" data-aos="fade-up">
                    <div class="card package-card h-100">
                        <img src="{{ $package->main_image ? asset('storage/' . $package->main_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" class="card-img-top package-image" alt="{{ $package->title }}">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">{{ $package->destination->name }}</span>
                            <h5 class="card-title">{{ $package->title }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($package->short_description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="fw-bold text-primary fs-4">${{ number_format($package->price) }}</span>
                                    <small class="text-muted d-block">{{ $package->duration_days }} Days</small>
                                </div>
                                <span class="badge bg-secondary">{{ $package->difficulty_level }}</span>
                            </div>
                            <a href="{{ route('packages.show', $package->slug) }}" class="btn btn-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info">No packages found matching your criteria.</div>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $packages->links() }}
            </div>
        </div>
    </div>
</div>
@endsection


