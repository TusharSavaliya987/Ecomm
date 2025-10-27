<x-core::layouts.base>
    @include('core/base::layouts.' . AdminAppearance::getCurrentLayout() . '.partials.before-content')

    <div @class([
        'page-wrapper',
        'rv-media-integrate-wrapper' => Route::currentRouteName() === 'media.index',
    ])>
        @include('core/base::layouts.partials.page-header')

        <div class="page-body page-content">
            <div class="{{ AdminAppearance::getContainerWidth() }}">
                {!! apply_filters('core_layout_before_content', null) !!}

                @yield('content')

                {!! apply_filters('core_layout_after_content', null) !!}
            </div>
        </div>

        @include('core/base::layouts.partials.footer')
    </div>

    @include('core/base::layouts.' . AdminAppearance::getCurrentLayout() . '.partials.after-content')

    <x-slot:header-layout>
        @if (\Botble\Base\Supports\Core::make()->isSkippedLicenseReminder())
            @include('core/base::system.license-invalid', ['hidden' => false])
        @endif
    </x-slot:header-layout>

    <x-slot:footer>
        @include('core/base::global-search.form')
        @include('core/media::partials.media')

        {!! rescue(fn () => app(Tighten\Ziggy\BladeRouteGenerator::class)->generate(), report: false) !!}

        @if(App::hasDebugModeEnabled())
            <x-core::debug-badge />
        @endif

        {{-- Lazy Loading Script Override --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Apply lazy loading CSS
                const style = document.createElement('style');
                style.textContent = `
                    .lazy {
                        opacity: 0;
                        transition: opacity 0.3s ease-in-out;
                    }
                    .lazy.loaded {
                        opacity: 1;
                    }
                    /* Add specific styles for placeholders if needed */
                    img.lazy:not(.loaded) {
                        background-color: #f0f0f0; /* Light gray background */
                        min-height: 50px; /* Adjust as needed */
                        min-width: 50px; /* Adjust as needed */
                        display: inline-block; /* Or block, depending on context */
                    }
                `;
                document.head.appendChild(style);

                // Override the core media component's image rendering
                if (typeof Core !== 'undefined' && Core.Media) {
                    const originalRenderImage = Core.Media.renderImage;
                    Core.Media.renderImage = function(image, size = 'thumb') {
                        const defaultImage = '{{ RvMedia::getDefaultImage() }}';
                        const actualSrc = image.url || defaultImage;
                        const placeholder = 'data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%201%201%22%3E%3C%2Fsvg%3E';
                        const alt = image.alt || 'Image';

                        return `
                            <img src="${placeholder}"
                                 data-src="${actualSrc}"
                                 alt="${alt}"
                                 class="lazy"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='${defaultImage}';">
                        `;
                    };

                    // Trigger lazy load update if media component re-renders
                    $(document).on('core-media-render-items-completed', function() {
                        if (typeof OptimizedLazyLoader !== 'undefined') {
                             new OptimizedLazyLoader().observeImages(); // Re-observe images
                        } else if (window.lazyLoadInstance) { // Example if using a global instance
                            window.lazyLoadInstance.observeImages();
                        }
                        // If your lazy loader is initialized globally, you might call a refresh method
                        // Example: if (window.myLazyLoader) window.myLazyLoader.update();
                    });
                }

                // Initialize your main lazy loader instance if not already done elsewhere
                // Ensure optimized-lazy-load.js is loaded *before* this point
                if (typeof OptimizedLazyLoader !== 'undefined') {
                    window.lazyLoadInstance = new OptimizedLazyLoader();
                } else {
                    console.warn('OptimizedLazyLoader class not found. Lazy loading might not work correctly.');
                }
            });
        </script>
    </x-slot:footer>
</x-core::layouts.base>
