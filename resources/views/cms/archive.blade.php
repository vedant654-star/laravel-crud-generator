@extends('cms.layouts.master')

@section('title', $archiveTitle . ' - Laravel')
@section('body_class', 'archive')

@section('content')

<header class="archive-header mb-4 pb-3 border-bottom">
    <h1 class="archive-title">{{ $archiveTitle }}</h1>
    @if(! empty($archiveDescription))
    <p class="archive-description text-muted">{{ $archiveDescription }}</p>
    @endif
</header>

@forelse($posts as $post)
<article class="post-item mb-4 pb-4 border-bottom">
    <div class="row g-3">

        @if($post->thumbnail)
        <div class="col-md-3">
            <a href="{{ route('cms.single', $post->slug) }}">
                <img src="{{ Storage::url($post->thumbnail) }}" alt="{{ $post->title }}"
                     class="img-fluid rounded" style="height:140px; width:100%; object-fit:cover">
            </a>
        </div>
        @endif

        <div class="{{ $post->thumbnail ? 'col-md-9' : 'col-12' }}">
            <div class="post-meta mb-1">
                <small class="text-muted">
                    <i class="fas fa-calendar me-1"></i>{{ $post->published_at?->format('M d, Y') }}
                    &bull;
                    <i class="fas fa-user me-1"></i>{{ $post->author->name ?? 'Admin' }}
                </small>
            </div>
            <h4 class="post-title mb-2">
                <a href="{{ route('cms.single', $post->slug) }}" class="text-decoration-none text-dark">
                    {{ $post->title }}
                </a>
            </h4>
            <p class="text-muted mb-2">{{ Str::limit($post->excerpt, 150) }}</p>
            <a href="{{ route('cms.single', $post->slug) }}" class="btn btn-sm btn-outline-primary">
                Read More
            </a>
        </div>

    </div>
</article>
@empty
<div class="alert alert-light text-center py-5">
    <i class="fas fa-inbox fa-2x mb-3 text-muted"></i>
    <p class="text-muted mb-0">No posts found.</p>
</div>
@endforelse

{{-- Pagination --}}
<div class="mt-4">
    {{ $posts->links() }}
</div>

@endsection
