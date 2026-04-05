<nav class="navbar navbar-expand-lg navbar-theme shadow-sm" id="main-navbar">
    <div class="container-fluid px-4">

        {{-- Brand --}}
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            <i class="fas fa-cube me-2"></i>Laravel
        </a>

        {{-- Sidebar Toggle (mobile) --}}
        <button class="btn btn-link text-theme d-lg-none me-2" id="sidebar-toggle-mobile">
            <i class="fas fa-bars"></i>
        </button>

        <div class="d-flex align-items-center ms-auto gap-3">

            {{-- Sidebar Toggle (desktop) --}}
            <button class="btn btn-link text-theme d-none d-lg-inline-block p-0" id="sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>

            {{-- Notifications --}}
            <div class="dropdown">
                <button class="btn btn-link text-theme p-0 position-relative" data-bs-toggle="dropdown">
                    <i class="fas fa-bell fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem">
                        3
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:280px">
                    <li><h6 class="dropdown-header">Notifications</h6></li>
                    <li><a class="dropdown-item py-2" href="#">No new notifications</a></li>
                </ul>
            </div>

            {{-- User Menu --}}
            @auth
            <div class="dropdown">
                <button class="btn btn-link text-theme p-0 d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <div class="avatar-circle">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="d-none d-md-inline fw-medium">{{ auth()->user()->name }}</span>
                    <i class="fas fa-chevron-down small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-user me-2"></i> Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-cog me-2"></i> Settings
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            @endauth

        </div>
    </div>
</nav>
