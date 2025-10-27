class InfiniteScroll {
    constructor(options) {
        this.options = {
            container: '.products-container',
            item: '.product-item',
            path: '.pagination a',
            append: '.products',
            history: false,
            scrollThreshold: 400,
            ...options
        };

        this.loading = false;
        this.init();
    }

    init() {
        this.container = document.querySelector(this.options.container);
        if (!this.container) return;

        window.addEventListener('scroll', this.onScroll.bind(this));
    }

    onScroll() {
        if (this.loading) return;

        const scrollHeight = document.documentElement.scrollHeight;
        const scrollTop = window.scrollY;
        const clientHeight = document.documentElement.clientHeight;

        if (scrollHeight - (scrollTop + clientHeight) < this.options.scrollThreshold) {
            this.loadMore();
        }
    }

    async loadMore() {
        if (this.loading) return;

        this.loading = true;
        const nextPage = this.getNextPage();

        if (!nextPage) {
            this.loading = false;
            return;
        }

        try {
            const response = await fetch(nextPage);
            const data = await response.json();

            if (data.items && data.items.length) {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = data.items.join('');
                
                this.container.insertAdjacentHTML('beforeend', data.items.join(''));
                
                if (data.current_page >= data.last_page) {
                    window.removeEventListener('scroll', this.onScroll.bind(this));
                }
            }
        } catch (error) {
            console.error('Error loading more items:', error);
        }

        this.loading = false;
    }

    getNextPage() {
        const currentPage = this.getCurrentPage();
        const url = new URL(window.location.href);
        url.searchParams.set('page', currentPage + 1);
        return url.toString();
    }

    getCurrentPage() {
        const urlParams = new URLSearchParams(window.location.search);
        return parseInt(urlParams.get('page')) || 1;
    }
}

// Initialize infinite scroll
document.addEventListener('DOMContentLoaded', () => {
    new InfiniteScroll({
        container: '.products-container',
        item: '.product-item'
    });
}); 