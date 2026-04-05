<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg bg-primary navbar-dark px-4">
    <span class="navbar-brand fw-bold">{{ config('app.name') }}</span>
    <div class="ms-auto">
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </button>
        </form>
    </div>
</nav>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <span class="text-muted small">Welcome, {{ auth()->user()->name }}</span>
    </div>
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i> You are logged in successfully!
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <h6 class="fw-semibold mb-3">Quick Actions</h6>
            <p class="text-muted small">Your CRUD resources will appear here after generation.</p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
