@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Edit Post</h1>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            {{-- Alert --}}
            <div id="form-alert" class="d-none"></div>

            <form id="edit-form">
                @csrf
                @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="body" class="form-label">Body</label>
                <textarea name="body" id="body" class="form-control @error('body') is-invalid @enderror" rows="4">{{ old('body', $post->body ?? '') }}</textarea>
                @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="published" id="published" value="1" class="form-check-input" {{ old('published', $post->published ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="published">Published</label>
                @error('published') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-warning" id="submit-btn">
                        <i class="fas fa-save me-1"></i> Update
                    </button>
                    <a href="{{ route('posts.index') }}" class="btn btn-light ms-2">Cancel</a>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.getElementById('edit-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const btn   = document.getElementById('submit-btn');
        const alert = document.getElementById('form-alert');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';

        const data = new FormData(this);

        fetch("{{ route('posts.update', $post->id) }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: data,
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                window.location.href = "{{ route('posts.index') }}";
            } else {
                alert.className = 'alert alert-danger';
                alert.innerHTML = Object.values(response.errors || {}).flat().join('<br>');
                alert.classList.remove('d-none');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save me-1"></i> Update';
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-1"></i> Update';
        });
    });
</script>
@endpush
