@extends('cms.layouts.master')

@section('title', 'Laravel - Home')
@section('meta_description', 'A Laravel CMS')
@section('body_class', 'home blog')

@section('content')

    {{-- Featured Post --}}
    @if($featured = $posts->first())
    <div class="featured-post mb-5">
        @if($featured->thumbnail)
        <img src="{{ Storage::url($featured->thumbnail) }}" alt="{{ $featured->title }}"
             class="img-fluid rounded mb-3 w-100" style="max-height:400px; object-fit:cover">
        @endif
        <div class="post-meta mb-2">
            <span class="text-muted small">
                <i class="fas fa-calendar me-1"></i>{{ $featured->published_at?->format('M d, Y') }}
                &bull;
                <i class="fas fa-folder me-1"></i>
                @foreach($featured->categories as $cat)
                    <a href="{{ route('cms.archive', ['type'=>'category','slug'=>$cat->slug]) }}">{{ $cat->name }}</a>{{ ! $loop->last ? ', ' : '' }}
                @endforeach
            </span>
        </div>
        <h2 class="post-title">
            <a href="{{ route('cms.single', $featured->slug) }}" class="text-decoration-none">
                {{ $featured->title }}
            </a>
        </h2>
        <p class="post-excerpt text-muted">{{ $featured->excerpt }}</p>
        <a href="{{ route('cms.single', $featured->slug) }}" class="btn btn-primary btn-sm">
            Read More <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    <hr class="mb-5">
    @endif

    {{-- Post Grid --}}
    <h3 class="section-title mb-4">Latest Posts</h3>
    <div class="row g-4">
        @foreach($posts->skip(1) as $post)
        <div class="col-md-6">
            <article class="post-card card h-100 border-0 shadow-sm">
                @if($post->thumbnail)
                <img src="{{ Storage::url($post->thumbnail) }}" alt="{{ $post->title }}"
                     class="card-img-top" style="height:200px; object-fit:cover">
                @endif
                <div class="card-body">
                    <div class="post-meta mb-2">
                        <small class="text-muted">{{ $post->published_at?->format('M d, Y') }}</small>
                    </div>
                    <h5 class="card-title">
                        <a href="{{ route('cms.single', $post->slug) }}" class="text-decoration-none text-dark">
                            {{ $post->title }}
                        </a>
                    </h5>
                    <p class="card-text text-muted small">{{ Str::limit($post->excerpt, 100) }}</p>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('cms.single', $post->slug) }}" class="btn btn-outline-primary btn-sm">
                        Read More
                    </a>
                </div>
            </article>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-5">
        {{ $posts->links() }}
    </div>

@endsection
