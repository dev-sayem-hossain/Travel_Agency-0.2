@extends('layouts.app')

@section('title', 'My Bookings - Travel Agency')

@section('content')
<div class="container py-5">
    <h1 class="display-5 fw-bold mb-4">My Bookings</h1>

    @if($bookings->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Booking Number</th>
                    <th>Package</th>
                    <th>Destination</th>
                    <th>Travel Date</th>
                    <th>Travelers</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td><strong>{{ $booking->booking_number }}</strong></td>
                    <td>{{ $booking->tourPackage->title }}</td>
                    <td>{{ $booking->tourPackage->destination->name }}</td>
                    <td>{{ $booking->travel_date->format('M d, Y') }}</td>
                    <td>{{ $booking->number_of_travelers }}</td>
                    <td>${{ number_format($booking->total_amount) }}</td>
                    <td>
                        @if($booking->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($booking->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @elseif($booking->status == 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @else
                            <span class="badge bg-info">Completed</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
    @else
    <div class="alert alert-info">
        <h5>No bookings yet!</h5>
        <p>Start exploring our amazing tour packages and book your next adventure.</p>
        <a href="{{ route('packages.index') }}" class="btn btn-primary">Browse Packages</a>
    </div>
    @endif
</div>
@endsection


