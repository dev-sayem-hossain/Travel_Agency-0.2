@extends('layouts.app')

@section('title', 'Manage Packages - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold">Tour Packages</h1>
        <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">Create New Package</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Destination</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($packages as $package)
                        <tr>
                            <td>
                                <img src="{{ $package->main_image ? asset('storage/' . $package->main_image) : 'https://via.placeholder.com/100' }}" alt="{{ $package->title }}" width="100" height="60" style="object-fit: cover;" class="rounded">
                            </td>
                            <td>{{ $package->title }}</td>
                            <td>{{ $package->destination->name }}</td>
                            <td>${{ number_format($package->price) }}</td>
                            <td>{{ $package->duration_days }} Days</td>
                            <td>
                                @if($package->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                                @if($package->is_featured)
                                    <span class="badge bg-primary">Featured</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.packages.show', $package->id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $packages->links() }}
            </div>
        </div>
    </div>
</div>
@endsection


