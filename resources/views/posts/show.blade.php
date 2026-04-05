@extends('layouts.app')

@section('title', 'Post Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Post Details</h1>
        <div>
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="mb-3 pb-3 border-bottom">
                <label class="fw-semibold text-muted small text-uppercase">Title</label>
                <p class="mb-0 mt-1">{{ $post->title ?? '—' }}</p>
            </div>
            <div class="mb-3 pb-3 border-bottom">
                <label class="fw-semibold text-muted small text-uppercase">Body</label>
                <p class="mb-0 mt-1">{{ $post->body ?? '—' }}</p>
            </div>
            <div class="mb-3 pb-3 border-bottom">
                <label class="fw-semibold text-muted small text-uppercase">Published</label>
                <p class="mb-0 mt-1">{{ $post->published ?? '—' }}</p>
            </div>

            <hr>
            <div class="mb-3">
                <strong>Created At:</strong>
                <span>{{ $post->created_at?->format('d M Y, h:i A') }}</span>
            </div>
            <div class="mb-3">
                <strong>Updated At:</strong>
                <span>{{ $post->updated_at?->format('d M Y, h:i A') }}</span>
            </div>

        </div>
    </div>

    {{-- Delete Section --}}
    <div class="card shadow-sm mt-4 border-danger">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h6 class="text-danger mb-1">Delete Post</h6>
                <small class="text-muted">This action cannot be undone.</small>
            </div>
            <button onclick="deletePost({{ $post->id }})" class="btn btn-danger">
                <i class="fas fa-trash me-1"></i> Delete
            </button>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function deletePost(id) {
        if (! confirm('Are you sure you want to delete this record?')) return;

        fetch(`/posts/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
            }
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                window.location.href = "{{ route('posts.index') }}";
            }
        });
    }
</script>
@endpush
