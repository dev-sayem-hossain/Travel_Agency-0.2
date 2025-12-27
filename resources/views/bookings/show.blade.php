@extends('layouts.app')

@section('title', 'Booking Details - Travel Agency')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Booking Details</h4>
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

                    <h5 class="mb-3">Package Information</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Package:</strong> {{ $booking->tourPackage->title }}
                        </div>
                        <div class="col-md-6">
                            <strong>Destination:</strong> {{ $booking->tourPackage->destination->name }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Travel Date:</strong> {{ $booking->travel_date->format('F d, Y') }}
                        </div>
                        <div class="col-md-6">
                            <strong>Number of Travelers:</strong> {{ $booking->number_of_travelers }}
                        </div>
                    </div>

                    @if($booking->special_requests)
                    <div class="mb-3">
                        <strong>Special Requests:</strong>
                        <p class="text-muted">{{ $booking->special_requests }}</p>
                    </div>
                    @endif

                    @if($booking->notes)
                    <div class="mb-3">
                        <strong>Admin Notes:</strong>
                        <p class="text-muted">{{ $booking->notes }}</p>
                    </div>
                    @endif

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Contact Email:</strong><br>
                            {{ $booking->contact_email }}
                        </div>
                        <div class="col-md-6">
                            <strong>Contact Phone:</strong><br>
                            {{ $booking->contact_phone }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Payment Summary</h5>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Price per person:</span>
                            <span>${{ number_format($booking->tourPackage->price) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Travelers:</span>
                            <span>{{ $booking->number_of_travelers }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total Amount:</strong>
                            <strong class="text-primary">${{ number_format($booking->total_amount) }}</strong>
                        </div>
                    </div>

                    @if($booking->payment)
                    <div class="alert alert-info">
                        <strong>Payment Status:</strong> {{ ucfirst($booking->payment->status) }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="card-title">Need Help?</h6>
                    <p class="small text-muted">Contact us if you have any questions about your booking.</p>
                    <a href="{{ route('contact') }}" class="btn btn-sm btn-outline-primary">Contact Support</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


