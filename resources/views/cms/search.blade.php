@extends('cms.layouts.master')

@section('title', 'Search: ' . request('q') . ' - Laravel')
@section('body_class', 'search-results')

@section('content')

<header class="search-header mb-4 pb-3 border-bottom">
    <h1 class="search-title">
        Search Results for: <span class="text-primary">{{ request('q') }}</span>
    </h1>
    <p class="text-muted">{{ $posts->total() }} result(s) found</p>

    <form action="{{ route('cms.search') }}" method="GET" class="mt-3">
        <div class="input-group" style="max-width:500px">
            <input type="search" name="q" class="form-control"
                   placeholder="Search..." value="{{ request('q') }}">
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-search me-1"></i> Search
            </button>
        </div>
    </form>
</header>

@forelse($posts as $post)
<article class="search-result-item mb-4 pb-4 border-bottom">
    <h4 class="mb-1">
        <a href="{{ route('cms.single', $post->slug) }}" class="text-decoration-none">
            {{ $post->title }}
        </a>
    </h4>
    <div class="post-meta mb-2">
        <small class="text-muted">
            <i class="fas fa-calendar me-1"></i>{{ $post->published_at?->format('M d, Y') }}
        </small>
    </div>
    <p class="text-muted mb-2">{{ Str::limit($post->excerpt, 200) }}</p>
    <a href="{{ route('cms.single', $post->slug) }}" class="btn btn-sm btn-outline-primary">
        Read More
    </a>
</article>
@empty
<div class="alert alert-light text-center py-5">
    <i class="fas fa-search fa-2x mb-3 text-muted"></i>
    <p class="text-muted mb-0">No results found for "<strong>{{ request('q') }}</strong>".</p>
    <p class="text-muted small">Try different keywords.</p>
</div>
@endforelse

<div class="mt-4">
    {{ $posts->appends(['q' => request('q')])->links() }}
</div>

@endsection
