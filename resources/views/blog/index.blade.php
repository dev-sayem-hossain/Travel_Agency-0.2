@extends('layouts.app')

@section('title', 'Travel Blog - Travel Agency')

@section('content')
<div class="container py-5">
    <h1 class="display-4 fw-bold mb-4">Travel Blog</h1>
    <div class="row g-4">
        @foreach($blogs as $blog)
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="card h-100">
                <img src="{{ $blog->featured_image ? asset('storage/' . $blog->featured_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" class="card-img-top" alt="{{ $blog->title }}" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <small class="text-muted">{{ $blog->published_at->format('M d, Y') }}</small>
                    <h5 class="card-title mt-2">{{ $blog->title }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($blog->excerpt, 100) }}</p>
                    <a href="{{ route('blog.show', $blog->slug) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">
        {{ $blogs->links() }}
    </div>
</div>
@endsection


