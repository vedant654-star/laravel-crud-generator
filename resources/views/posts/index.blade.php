@extends('layouts.app')

@section('title', 'Posts')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Posts</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add New
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="posts-table">
                    <thead class="table-light">
                        <tr>
                        <th>Title</th>
                        <th>Body</th>
                        <th>Published</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="posts-tbody">
                        <tr>
                            <td colspan="99" class="text-center py-4 text-muted">
                                <div class="spinner-border spinner-border-sm me-2"></div> Loading...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div id="posts-pagination" class="card-footer bg-white d-flex justify-content-end"></div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    var postsUrl = "{{ route('posts.index') }}";

    function loadPosts(page) {
        page = page || 1;

        fetch(postsUrl + '?page=' + page, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function(res) { return res.json(); })
        .then(function(response) {
            var tbody = document.getElementById('posts-tbody');
            tbody.innerHTML = '';

            var items = [];
            if (response.data && response.data.data) {
                items = response.data.data;
            } else if (Array.isArray(response.data)) {
                items = response.data;
            }

            if (items.length === 0) {
                tbody.innerHTML = '<tr><td colspan="99" class="text-center py-4 text-muted">No records found.</td></tr>';
                return;
            }

            items.forEach(function(item) {
                var row = '<tr>';
                row += '<td>' + (item.title !== null && item.title !== undefined ? item.title : '') + '</td>';
                row += '<td>' + (item.body !== null && item.body !== undefined ? item.body : '') + '</td>';
                row += '<td>' + (item.published !== null && item.published !== undefined ? item.published : '') + '</td>';
                row += '<td class="text-end">';
                row += '<a href="/posts/' + item.id + '" class="btn btn-sm btn-info me-1"><i class="fas fa-eye"></i></a>';
                row += '<a href="/posts/' + item.id + '/edit" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>';
                row += '<button onclick="deletePost(' + item.id + ')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>';
                row += '</td>';
                row += '</tr>';
                tbody.innerHTML += row;
            });

            // Pagination
            var pag = document.getElementById('posts-pagination');
            pag.innerHTML = '';
            if (response.data && response.data.last_page > 1) {
                var ul = '<ul class="pagination pagination-sm mb-0">';
                for (var p = 1; p <= response.data.last_page; p++) {
                    var active = p === response.data.current_page ? 'active' : '';
                    ul += '<li class="page-item ' + active + '"><button class="page-link" onclick="loadPosts(' + p + ')">' + p + '</button></li>';
                }
                ul += '</ul>';
                pag.innerHTML = ul;
            }
        })
        .catch(function(err) {
            var tbody = document.getElementById('posts-tbody');
            tbody.innerHTML = '<tr><td colspan="99" class="text-center py-4 text-danger">Failed to load data.</td></tr>';
            console.error(err);
        });
    }

    function deletePost(id) {
        if (!confirm('Are you sure you want to delete this record?')) return;

        fetch('/posts/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function(res) { return res.json(); })
        .then(function(response) {
            if (response.success) {
                loadPosts();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadPosts();
    });
</script>
@endpush
