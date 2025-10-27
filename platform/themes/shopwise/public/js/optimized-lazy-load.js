class OptimizedLazyLoader {
    constructor(options = {}) {
        this.options = {
            root: null,
            rootMargin: '50px 0px',
            threshold: 0.1,
            ...options
        };
        
        this.observer = null;
        this.images = [];
        this.init();
    }

    init() {
        if ('IntersectionObserver' in window) {
            this.observer = new IntersectionObserver(this.handleIntersection.bind(this), this.options);
            this.observeImages();
        } else {
            this.fallbackLazyLoad();
        }
    }

    observeImages() {
        this.images = document.querySelectorAll('img.lazy, source.lazy');
        this.images.forEach(img => this.observer.observe(img));
    }

    handleIntersection(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                this.loadImage(element);
                this.observer.unobserve(element);
            }
        });
    }

    loadImage(element) {
        if (element.tagName === 'SOURCE') {
            element.srcset = element.dataset.srcset;
        } else {
            element.src = element.dataset.src;
        }
        
        element.classList.add('loaded');
        
        // Remove placeholder after image is loaded
        element.addEventListener('load', () => {
            element.style.opacity = '1';
        });
    }

    fallbackLazyLoad() {
        let active = false;
        const lazyLoad = () => {
            if (active) return;
            active = true;

            setTimeout(() => {
                this.images = document.querySelectorAll('img.lazy, source.lazy');
                this.images.forEach(img => {
                    if ((img.getBoundingClientRect().top <= window.innerHeight + 100) && 
                        (img.getBoundingClientRect().bottom >= 0) && 
                        getComputedStyle(img).display !== "none") {
                        this.loadImage(img);
                    }
                });

                if (this.images.length === 0) {
                    document.removeEventListener("scroll", lazyLoad);
                    window.removeEventListener("resize", lazyLoad);
                    window.removeEventListener("orientationchange", lazyLoad);
                }

                active = false;
            }, 200);
        };

        document.addEventListener("scroll", lazyLoad);
        window.addEventListener("resize", lazyLoad);
        window.addEventListener("orientationchange", lazyLoad);
        lazyLoad();
    }
}

// Initialize lazy loader
document.addEventListener('DOMContentLoaded', () => {
    new OptimizedLazyLoader();
}); 