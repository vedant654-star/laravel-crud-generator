@extends('cms.layouts.master')

@section('title', $page->title . ' - Laravel')
@section('meta_description', $page->excerpt)
@section('body_class', 'page page-' . $page->slug)

@section('content')

<article class="cms-page" id="page-{{ $page->id }}">

    <header class="page-header mb-4">
        <h1 class="page-title">{{ $page->title }}</h1>
    </header>

    @if($page->thumbnail)
    <div class="page-thumbnail mb-4">
        <img src="{{ Storage::url($page->thumbnail) }}" alt="{{ $page->title }}"
             class="img-fluid rounded w-100" style="max-height:400px; object-fit:cover">
    </div>
    @endif

    <div class="page-content cms-content">
        {!! $page->content !!}
    </div>

</article>

@endsection
