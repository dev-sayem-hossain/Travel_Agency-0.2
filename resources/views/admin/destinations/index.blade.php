@extends('layouts.app')

@section('title', 'Manage Destinations - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold">Destinations</h1>
        <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">Create New Destination</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Country</th>
                            <th>Continent</th>
                            <th>Packages</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($destinations as $destination)
                        <tr>
                            <td>
                                <img src="{{ $destination->image ? asset('storage/' . $destination->image) : 'https://via.placeholder.com/100' }}" alt="{{ $destination->name }}" width="100" height="60" style="object-fit: cover;" class="rounded">
                            </td>
                            <td>{{ $destination->name }}</td>
                            <td>{{ $destination->country }}</td>
                            <td>{{ $destination->continent }}</td>
                            <td>{{ $destination->tour_packages_count }}</td>
                            <td>
                                @if($destination->is_featured)
                                    <span class="badge bg-primary">Featured</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.destinations.edit', $destination->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.destinations.destroy', $destination->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
                {{ $destinations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

