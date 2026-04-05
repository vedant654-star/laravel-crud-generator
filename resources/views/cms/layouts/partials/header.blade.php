<header class="cms-header" id="site-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-3">

            {{-- Site Branding --}}
            <div class="site-branding">
                <a href="{{ url('/') }}" class="site-title-link">
                    <h1 class="site-title mb-0">Laravel</h1>
                </a>
                <p class="site-description mb-0">A Laravel CMS</p>
            </div>

            {{-- Header Search --}}
            @if(true)
            <div class="header-search d-none d-md-block">
                <form action="{{ route('cms.search') }}" method="GET" class="d-flex">
                    <input type="search" name="q" class="form-control form-control-sm me-2"
                           placeholder="Search..." value="{{ request('q') }}">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
            @endif

        </div>
    </div>
</header>
