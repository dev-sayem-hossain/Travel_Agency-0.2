@extends('layouts.app')

@section('title', 'Book Package - Travel Agency')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Book: {{ $package->title }}</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <img src="{{ $package->main_image ? asset('storage/' . $package->main_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" class="img-fluid rounded mb-3" alt="{{ $package->title }}">
                        <p><strong>Destination:</strong> {{ $package->destination->name }}</p>
                        <p><strong>Price per person:</strong> ${{ number_format($package->price) }}</p>
                        <p><strong>Duration:</strong> {{ $package->duration_days }} Days</p>
                    </div>

                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="tour_package_id" value="{{ $package->id }}">

                        <div class="mb-3">
                            <label class="form-label">Travel Date *</label>
                            <input type="date" name="travel_date" class="form-control @error('travel_date') is-invalid @enderror" value="{{ old('travel_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            @error('travel_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Number of Travelers *</label>
                            <input type="number" name="number_of_travelers" class="form-control @error('number_of_travelers') is-invalid @enderror" value="{{ old('number_of_travelers', 1) }}" min="1" max="{{ $package->max_people }}" required>
                            @error('number_of_travelers')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Maximum {{ $package->max_people }} travelers</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact Email *</label>
                            <input type="email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror" value="{{ old('contact_email', auth()->user()->email) }}" required>
                            @error('contact_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact Phone *</label>
                            <input type="text" name="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ old('contact_phone', auth()->user()->phone) }}" required>
                            @error('contact_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Special Requests</label>
                            <textarea name="special_requests" class="form-control @error('special_requests') is-invalid @enderror" rows="3">{{ old('special_requests') }}</textarea>
                            @error('special_requests')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <strong>Total Amount:</strong> $<span id="totalAmount">{{ number_format($package->price) }}</span>
                            <small class="d-block text-muted">Price per person × Number of travelers</small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">Confirm Booking</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelector('input[name="number_of_travelers"]').addEventListener('input', function() {
        const price = {{ $package->price }};
        const travelers = parseInt(this.value) || 1;
        const total = price * travelers;
        document.getElementById('totalAmount').textContent = total.toLocaleString();
    });
</script>
@endpush
@endsection


