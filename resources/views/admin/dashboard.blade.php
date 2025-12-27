@extends('layouts.app')

@section('title', 'Admin Dashboard - Travel Agency')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5 fw-bold">Admin Dashboard</h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Total Bookings</h6>
                    <h2 class="mb-0">{{ $stats['total_bookings'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Pending Bookings</h6>
                    <h2 class="mb-0">{{ $stats['pending_bookings'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Total Revenue</h6>
                    <h2 class="mb-0">${{ number_format($stats['total_revenue']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Total Users</h6>
                    <h2 class="mb-0">{{ $stats['total_users'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Packages</h6>
                    <h3 class="mb-0">{{ $stats['total_packages'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Active Packages</h6>
                    <h3 class="mb-0">{{ $stats['active_packages'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Monthly Revenue</h5>
                </div>
                <div class="card-body">
                    <div id="revenueChart"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Booking Status</h5>
                </div>
                <div class="card-body">
                    <div id="statusChart"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings & Popular Packages -->
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Bookings</h5>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Booking #</th>
                                    <th>User</th>
                                    <th>Package</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBookings as $booking)
                                <tr>
                                    <td>{{ $booking->booking_number }}</td>
                                    <td>{{ $booking->user->name }}</td>
                                    <td>{{ Str::limit($booking->tourPackage->title, 30) }}</td>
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
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Popular Packages</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        @foreach($popularPackages as $package)
                        <li class="mb-3 pb-3 border-bottom">
                            <strong>{{ $package->title }}</strong><br>
                            <small class="text-muted">{{ $package->bookings_count }} bookings</small>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Revenue Chart
    const revenueData = @json($monthlyRevenue->map(function($item) {
        return [
            new Date($item->year, $item->month - 1).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }),
            parseFloat($item->revenue)
        ];
    }));

    const revenueOptions = {
        series: [{
            name: 'Revenue',
            data: revenueData.map(item => item[1])
        }],
        chart: {
            type: 'area',
            height: 350
        },
        xaxis: {
            categories: revenueData.map(item => item[0])
        },
        colors: ['#667eea']
    };

    const revenueChart = new ApexCharts(document.querySelector("#revenueChart"), revenueOptions);
    revenueChart.render();

    // Status Chart
    const statusData = @json($bookingStatus);
    const statusOptions = {
        series: statusData.map(item => item.count),
        chart: {
            type: 'donut',
            height: 300
        },
        labels: statusData.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1)),
        colors: ['#fbbf24', '#10b981', '#ef4444', '#3b82f6']
    };

    const statusChart = new ApexCharts(document.querySelector("#statusChart"), statusOptions);
    statusChart.render();
</script>
@endpush
@endsection


