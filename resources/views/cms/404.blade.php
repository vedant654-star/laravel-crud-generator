@extends('cms.layouts.master')

@section('title', '404 Not Found - Laravel')
@section('body_class', 'error-404')

@section('content')

<div class="error-404-content text-center py-5">
    <div class="error-code display-1 fw-bold text-primary">404</div>
    <h2 class="mt-3 mb-3">Page Not Found</h2>
    <p class="text-muted mb-4">
        The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
    </p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="{{ url('/') }}" class="btn btn-primary">
            <i class="fas fa-home me-2"></i> Go Home
        </a>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Go Back
        </a>
    </div>

    @if(true)
    <div class="mt-5" style="max-width:400px; margin-inline:auto">
        <p class="text-muted small mb-2">Or try searching for what you need:</p>
        <form action="{{ route('cms.search') }}" method="GET" class="d-flex">
            <input type="search" name="q" class="form-control me-2" placeholder="Search...">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
    @endif
</div>

@endsection
