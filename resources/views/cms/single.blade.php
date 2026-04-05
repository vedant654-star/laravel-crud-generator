@extends('cms.layouts.master')

@section('title', $post->title . ' - Laravel')
@section('meta_description', $post->excerpt)
@section('body_class', 'single single-post')

@section('content')

<article class="single-post" id="post-{{ $post->id }}">

    {{-- Post Header --}}
    <header class="post-header mb-4">
        <div class="post-meta mb-2">
            <span class="text-muted small">
                <i class="fas fa-calendar me-1"></i>{{ $post->published_at?->format('F d, Y') }}
                &bull;
                <i class="fas fa-user me-1"></i>{{ $post->author->name ?? 'Admin' }}
                @if($post->categories->isNotEmpty())
                &bull;
                <i class="fas fa-folder me-1"></i>
                @foreach($post->categories as $cat)
                    <a href="{{ route('cms.archive', ['type'=>'category','slug'=>$cat->slug]) }}">{{ $cat->name }}</a>{{ ! $loop->last ? ', ' : '' }}
                @endforeach
                @endif
            </span>
        </div>
        <h1 class="post-title">{{ $post->title }}</h1>
    </header>

    {{-- Featured Image --}}
    @if($post->thumbnail)
    <div class="post-thumbnail mb-4">
        <img src="{{ Storage::url($post->thumbnail) }}" alt="{{ $post->title }}"
             class="img-fluid rounded w-100" style="max-height:500px; object-fit:cover">
    </div>
    @endif

    {{-- Post Content --}}
    <div class="post-content cms-content">
        {!! $post->content !!}
    </div>

    {{-- Tags --}}
    @if(true && $post->tags->isNotEmpty())
    <div class="post-tags mt-4 pt-3 border-top">
        <i class="fas fa-tags me-2 text-muted"></i>
        @foreach($post->tags as $tag)
        <a href="{{ route('cms.archive', ['type'=>'tag','slug'=>$tag->slug]) }}"
           class="badge bg-light text-dark text-decoration-none me-1 p-2">
            {{ $tag->name }}
        </a>
        @endforeach
    </div>
    @endif

    {{-- Post Navigation --}}
    <nav class="post-navigation mt-5 pt-3 border-top">
        <div class="row">
            <div class="col-6">
                @if($prev)
                <a href="{{ route('cms.single', $prev->slug) }}" class="text-decoration-none">
                    <small class="text-muted d-block"><i class="fas fa-arrow-left me-1"></i> Previous</small>
                    <span>{{ Str::limit($prev->title, 50) }}</span>
                </a>
                @endif
            </div>
            <div class="col-6 text-end">
                @if($next)
                <a href="{{ route('cms.single', $next->slug) }}" class="text-decoration-none">
                    <small class="text-muted d-block">Next <i class="fas fa-arrow-right ms-1"></i></small>
                    <span>{{ Str::limit($next->title, 50) }}</span>
                </a>
                @endif
            </div>
        </div>
    </nav>

    {{-- Comments --}}
    @if(true)
    <div class="comments-section mt-5">
        <h4>Comments</h4>
        <p class="text-muted">Comments are enabled for this post.</p>
    </div>
    @endif

</article>

@endsection
