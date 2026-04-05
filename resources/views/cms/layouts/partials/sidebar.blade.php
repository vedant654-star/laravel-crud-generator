<aside class="cms-sidebar" id="secondary">

    {{-- Search Widget --}}
    @if(true)
    <div class="widget widget-search mb-4">
        <h4 class="widget-title">Search</h4>
        <form action="{{ route('cms.search') }}" method="GET">
            <div class="input-group">
                <input type="search" name="q" class="form-control"
                       placeholder="Search..." value="{{ request('q') }}">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- Recent Posts Widget --}}
    <div class="widget widget-recent-posts mb-4">
        <h4 class="widget-title">Recent Posts</h4>
        <ul class="list-unstyled">
            @foreach(\App\Models\Cms\Post::published()->latest()->take(5)->get() as $recent)
            <li class="mb-2 pb-2 border-bottom">
                <a href="{{ route('cms.single', $recent->slug) }}" class="text-decoration-none">
                    {{ $recent->title }}
                </a>
                <small class="d-block text-muted">{{ $recent->published_at?->format('M d, Y') }}</small>
            </li>
            @endforeach
        </ul>
    </div>

    {{-- Categories Widget --}}
    <div class="widget widget-categories mb-4">
        <h4 class="widget-title">Categories</h4>
        <ul class="list-unstyled">
            @foreach(\App\Models\Cms\Category::withCount('posts')->get() as $category)
            <li class="d-flex justify-content-between mb-1">
                <a href="{{ route('cms.archive', ['type' => 'category', 'slug' => $category->slug]) }}"
                   class="text-decoration-none">
                    {{ $category->name }}
                </a>
                <span class="badge bg-secondary">{{ $category->posts_count }}</span>
            </li>
            @endforeach
        </ul>
    </div>

    {{-- Tags Widget --}}
    @if(true)
    <div class="widget widget-tags mb-4">
        <h4 class="widget-title">Tags</h4>
        <div class="tag-cloud">
            @foreach(\App\Models\Cms\Tag::withCount('posts')->get() as $tag)
            <a href="{{ route('cms.archive', ['type' => 'tag', 'slug' => $tag->slug]) }}"
               class="badge bg-light text-dark text-decoration-none me-1 mb-1 p-2">
                {{ $tag->name }}
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Dynamic Widgets --}}
    @foreach(\App\Models\Cms\Widget::where('location', 'sidebar')->where('is_active', true)->orderBy('order')->get() as $widget)
    <div class="widget mb-4">
        <h4 class="widget-title">{{ $widget->title }}</h4>
        <div class="widget-content">{!! $widget->content !!}</div>
    </div>
    @endforeach

</aside>
