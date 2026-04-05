<nav class="cms-navbar navbar navbar-expand-lg" id="primary-navigation">
    <div class="container">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="primary-menu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>

                {{-- Dynamic menu items from CMS --}}
                @php $menus = cache()->remember('cms_primary_menu', 300, fn() => \App\Models\Cms\Menu::with('items')->where('location', 'primary')->first()); @endphp

                @if($menus && $menus->items->isNotEmpty())
                    @foreach($menus->items->whereNull('parent_id')->sortBy('order') as $item)
                        @php $children = $menus->items->where('parent_id', $item->id); @endphp

                        @if($children->isNotEmpty())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="{{ $item->url }}" data-bs-toggle="dropdown">
                                {{ $item->label }}
                            </a>
                            <ul class="dropdown-menu">
                                @foreach($children->sortBy('order') as $child)
                                <li>
                                    <a class="dropdown-item" href="{{ $child->url }}">{{ $child->label }}</a>
                                </li>
                                @endforeach
                            </ul>
                        </li>
                        @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->url() === $item->url ? 'active' : '' }}"
                               href="{{ $item->url }}">{{ $item->label }}</a>
                        </li>
                        @endif
                    @endforeach
                @endif

            </ul>

            {{-- Mobile Search --}}
            @if(true)
            <form action="{{ route('cms.search') }}" method="GET" class="d-flex d-lg-none mt-2">
                <input type="search" name="q" class="form-control form-control-sm me-2"
                       placeholder="Search..." value="{{ request('q') }}">
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            @endif

        </div>
    </div>
</nav>
