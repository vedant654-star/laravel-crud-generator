<div id="sidebar-wrapper" class="sidebar-theme">
    <div class="sidebar-inner d-flex flex-column h-100">

        {{-- Sidebar Header --}}
        <div class="sidebar-header d-flex align-items-center px-3 py-3">
            <i class="fas fa-th-large me-2"></i>
            <span class="sidebar-brand-text fw-semibold">Menu</span>
        </div>

        <hr class="sidebar-divider mx-3 my-0">

        {{-- Navigation --}}
        <nav class="sidebar-nav flex-grow-1 py-3">
            <ul class="nav flex-column px-2">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a class="nav-link sidebar-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-section-label px-3 mt-3 mb-1">
                    <small class="text-uppercase fw-semibold opacity-50" style="font-size:0.7rem">Management</small>
                </li>

                {{-- Dynamic CRUD links will be injected here by the package --}}
                @if(config('crud-generator.sidebar_links'))
                    @foreach(config('crud-generator.sidebar_links') as $link)
                    <li class="nav-item">
                        <a class="nav-link sidebar-link {{ request()->is($link['route'].'*') ? 'active' : '' }}"
                           href="{{ url($link['route']) }}">
                            <i class="{{ $link['icon'] ?? 'fas fa-circle' }} me-2"></i>
                            <span>{{ $link['label'] }}</span>
                        </a>
                    </li>
                    @endforeach
                @endif

                <li class="sidebar-section-label px-3 mt-3 mb-1">
                    <small class="text-uppercase fw-semibold opacity-50" style="font-size:0.7rem">System</small>
                </li>

                <li class="nav-item">
                    <a class="nav-link sidebar-link {{ request()->is('settings*') ? 'active' : '' }}" href="#">
                        <i class="fas fa-cog me-2"></i>
                        <span>Settings</span>
                    </a>
                </li>

            </ul>
        </nav>

        <hr class="sidebar-divider mx-3 my-0">

        {{-- Sidebar Footer --}}
        <div class="sidebar-footer px-3 py-3">
            <small class="opacity-50">Laravel &copy; 2026</small>
        </div>

    </div>
</div>
