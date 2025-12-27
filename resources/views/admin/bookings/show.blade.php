@extends('layouts.app')

@section('title', 'Booking Details - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold">Booking Details</h1>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Booking Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Booking Number:</strong><br>
                            <span class="fs-5">{{ $booking->booking_number }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong><br>
                            @if($booking->status == 'pending')
                                <span class="badge bg-warning fs-6">Pending</span>
                            @elseif($booking->status == 'approved')
                                <span class="badge bg-success fs-6">Approved</span>
                            @elseif($booking->status == 'cancelled')
                                <span class="badge bg-danger fs-6">Cancelled</span>
                            @else
                                <span class="badge bg-info fs-6">Completed</span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Package Information</h6>
                    <p><strong>Package:</strong> {{ $booking->tourPackage->title }}</p>
                    <p><strong>Destination:</strong> {{ $booking->tourPackage->destination->name }}</p>
                    <p><strong>Travel Date:</strong> {{ $booking->travel_date->format('F d, Y') }}</p>
                    <p><strong>Number of Travelers:</strong> {{ $booking->number_of_travelers }}</p>
                    <p><strong>Total Amount:</strong> ${{ number_format($booking->total_amount) }}</p>

                    @if($booking->special_requests)
                    <div class="mt-3">
                        <strong>Special Requests:</strong>
                        <p class="text-muted">{{ $booking->special_requests }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $booking->user->name }}</p>
                    <p><strong>Email:</strong> {{ $booking->contact_email }}</p>
                    <p><strong>Phone:</strong> {{ $booking->contact_phone }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Update Status</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.bookings.update-status', $booking->id) }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-3">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-select" required>
                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $booking->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ $booking->notes }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

