@extends('layouts.app')

@section('title', $blog->title . ' - Travel Agency')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <img src="{{ $blog->featured_image ? asset('storage/' . $blog->featured_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800' }}" class="img-fluid rounded mb-4" alt="{{ $blog->title }}">
            <small class="text-muted">{{ $blog->published_at->format('F d, Y') }} • By {{ $blog->author->name }}</small>
            <h1 class="display-4 fw-bold my-3">{{ $blog->title }}</h1>
            <div class="mb-4">
                {!! $blog->content !!}
            </div>
        </div>
    </div>

    @if($recentBlogs->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Recent Posts</h3>
            <div class="row g-4">
                @foreach($recentBlogs as $recent)
                <div class="col-md-4">
                    <div class="card">
                        <img src="{{ $recent->featured_image ? asset('storage/' . $recent->featured_image) : 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400' }}" class="card-img-top" alt="{{ $recent->title }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="card-title">{{ $recent->title }}</h6>
                            <a href="{{ route('blog.show', $recent->slug) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection


