@extends('layouts.app')

@section('title', 'Edit Package - Admin')

@section('content')
<div class="container-fluid py-4">
    <h1 class="display-5 fw-bold mb-4">Edit Tour Package</h1>
    
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.packages.update', $package->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $package->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Short Description *</label>
                    <textarea name="short_description" class="form-control" rows="2" required>{{ old('short_description', $package->short_description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-control" rows="5" required>{{ old('description', $package->description) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Destination *</label>
                        <select name="destination_id" class="form-select" required>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest->id }}" {{ $package->destination_id == $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price *</label>
                        <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price', $package->price) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Duration (Days) *</label>
                        <input type="number" name="duration_days" class="form-control" value="{{ old('duration_days', $package->duration_days) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Max People *</label>
                        <input type="number" name="max_people" class="form-control" value="{{ old('max_people', $package->max_people) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Difficulty Level *</label>
                        <select name="difficulty_level" class="form-select" required>
                            <option value="Easy" {{ $package->difficulty_level == 'Easy' ? 'selected' : '' }}>Easy</option>
                            <option value="Moderate" {{ $package->difficulty_level == 'Moderate' ? 'selected' : '' }}>Moderate</option>
                            <option value="Hard" {{ $package->difficulty_level == 'Hard' ? 'selected' : '' }}>Hard</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Main Image</label>
                    @if($package->main_image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $package->main_image) }}" alt="Current" width="200" class="rounded">
                        </div>
                    @endif
                    <input type="file" name="main_image" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_featured" value="1" class="form-check-input" {{ $package->is_featured ? 'checked' : '' }}>
                        <label class="form-check-label">Featured Package</label>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $package->is_active ? 'checked' : '' }}>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Package</button>
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

