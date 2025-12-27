@extends('layouts.app')

@section('title', 'Edit Destination - Admin')

@section('content')
<div class="container-fluid py-4">
    <h1 class="display-5 fw-bold mb-4">Edit Destination</h1>
    
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.destinations.update', $destination->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $destination->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-control" rows="5" required>{{ old('description', $destination->description) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Country *</label>
                        <input type="text" name="country" class="form-control" value="{{ old('country', $destination->country) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Continent *</label>
                        <input type="text" name="continent" class="form-control" value="{{ old('continent', $destination->continent) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Image</label>
                    @if($destination->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $destination->image) }}" alt="Current" width="200" class="rounded">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_featured" value="1" class="form-check-input" {{ $destination->is_featured ? 'checked' : '' }}>
                        <label class="form-check-label">Featured Destination</label>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Destination</button>
                    <a href="{{ route('admin.destinations.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

