<footer class="cms-footer" id="site-footer">
    <div class="container">

        <div class="row py-5">

            {{-- About Column --}}
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="footer-widget-title">Laravel</h5>
                <p class="text-muted">A Laravel CMS</p>
            </div>

            {{-- Footer Menu --}}
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="footer-widget-title">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}" class="footer-link">Home</a></li>
                    <li><a href="{{ route('cms.archive') }}" class="footer-link">Blog</a></li>
                </ul>
            </div>

            {{-- Footer Widgets --}}
            <div class="col-md-4">
                @foreach(\App\Models\Cms\Widget::where('location', 'footer')->where('is_active', true)->orderBy('order')->get() as $widget)
                <div class="mb-3">
                    <h5 class="footer-widget-title">{{ $widget->title }}</h5>
                    <div>{!! $widget->content !!}</div>
                </div>
                @endforeach
            </div>

        </div>

        <hr class="footer-divider">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center py-3">
            <p class="mb-0 text-muted small">&copy; 2026 Laravel. All rights reserved.</p>
            <p class="mb-0 text-muted small">Powered by <a href="https://laravel.com" class="footer-link">Laravel</a></p>
        </div>

    </div>
</footer>
