@php
    Theme::set('pageName', $product->name);
    Theme::asset()->usePath()->add('lightGallery-css', 'plugins/lightGallery/css/lightgallery.min.css');
    Theme::asset()->container('footer')->usePath()
        ->add('lightGallery-js', 'plugins/lightGallery/js/lightgallery.min.js', ['jquery']);
@endphp

<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-5 mb-4 mb-md-0">
                <div class="product-image">
                    <div class="product_img_box">
                        <img id="product_img" src="{{ RvMedia::getImageUrl($product->image, 'medium', false, RvMedia::getDefaultImage()) }}" data-zoom-enable="{{ theme_option('enabled_product_image_zoom', 'yes') == 'yes' ? 'true' : 'false' }}" data-zoom-image="{{ RvMedia::getImageUrl($product->image, null, false, RvMedia::getDefaultImage()) }}" alt="{{ $product->name }}" loading="lazy" />
                        <a href="#" class="product_img_zoom" title="Zoom">
                            <span class="linearicons-zoom-in"></span>
                        </a>
                    </div>
                    <div id="pr_item_gallery" class="product_gallery_item slick_slider" data-slides-to-show="4" data-slides-to-scroll="1" data-infinite="false">
                        @foreach ($productImages as $img)
                            <div class="item">
                                <a href="#" class="product_gallery_item @if ($loop->first) active @endif" data-image="{{ RvMedia::getImageUrl($img, 'medium') }}" data-zoom-image="{{ RvMedia::getImageUrl($img) }}">
                                    <img src="{{ RvMedia::getImageUrl($img, 'thumb') }}" alt="{{ $product->name }}" loading="lazy"/>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-7 col-md-7">
                <div class="pr_detail">
                <div class="product_description">
                    <h4 class="product_title"><a href="{{ $product->url }}">{{ $product->name }}</a></h4>
                    <div class="product_price">
                        <span class="price product-sale-price-text">{{ format_price($product->front_sale_price_with_taxes) }}</span>
                        <del class="product-price-text" @if ($product->front_sale_price == $product->price) style="display: none" @endif>{{ format_price($product->price_with_taxes) }}</del>
                        <div class="on_sale" @if ($product->front_sale_price == $product->price) style="display: none" @endif>
                            <span class="on_sale_percentage_text">{{ get_sale_percentage($product->price, $product->front_sale_price) }}</span> <span>{{ __('Off') }}</span>
                        </div>
                    </div>
                    @if (EcommerceHelper::isReviewEnabled())
                        @if ($product->reviews_count > 0)
                            <div class="rating_wrap">
                                <div class="rating">
                                    <div class="product_rate" style="width: {{ $product->reviews_avg * 20 }}%"></div>
                                </div>
                                <span class="rating_num">({{ $product->reviews_count }})</span>
                            </div>
                        @endif
                    @endif
                    <div class="clearfix"></div>
                    <div class="pr_desc">
                        {!! apply_filters('ecommerce_before_product_description', null, $product) !!}
                        <p>{!! BaseHelper::clean($product->description) !!}</p>
                        {!! apply_filters('ecommerce_after_product_description', null, $product) !!}
                    </div>

                    <div class="cart_extra">
                        <form class="add-to-cart-form" method="POST" action="{{ route('public.cart.add-to-cart') }}">
                            @csrf

                            @if ($product->variations()->count() > 0)
                                <div class="pr_switch_wrap">
                                    {!! render_product_swatches($product, [
                                        'selected' => $selectedAttrs,
                                        'view'     => Theme::getThemeNamespace() . '::views.ecommerce.attributes.swatches-renderer'
                                    ]) !!}
                                </div>
                            @endif

                           {!! render_product_options($product) !!}

                            <hr />

                            {!! apply_filters(ECOMMERCE_PRODUCT_DETAIL_EXTRA_HTML, null, $product) !!}
                            <input type="hidden" name="id" id="hidden-product-id" value="{{ ($product->is_variation || !$product->defaultVariation->product_id) ? $product->id : $product->defaultVariation->product_id }}"/>
                            @if (EcommerceHelper::isCartEnabled())
                                <div class="cart-product-quantity">
                                    <div class="quantity float-left">
                                        <input type="button" value="-" class="minus">
                                        <input type="text" name="qty" value="1" title="{{ __('Qty') }}" class="qty" size="4">
                                        <input type="button" value="+" class="plus">
                                    </div> &nbsp;
                                    <div class="float-right number-items-available" style="@if (!$product->isOutOfStock()) display: none; @endif line-height: 45px;">
                                        @if ($product->isOutOfStock())
                                            <span class="text-danger">({{ __('Out of stock') }})</span>
                                        @endif
                                    </div>
                                </div>
                                <br>
                            @endif
                            <div class="cart_btn">
                                @if (EcommerceHelper::isCartEnabled())
                                    <button class="btn btn-fill-out @if ($product->isOutOfStock()) btn-disabled @endif" type="submit" @if ($product->isOutOfStock()) disabled @endif><i class="icon-basket-loaded"></i> {{ __('Add to cart') }}</button>
                                @endif
                                @if (EcommerceHelper::isQuickBuyButtonEnabled())
                                    &nbsp;
                                    <button class="btn btn-dark @if ($product->isOutOfStock()) btn-disabled @endif" type="submit" @if ($product->isOutOfStock()) disabled @endif name="checkout">{{ __('Quick Buy') }}</button>
                                @endif
                                @if (EcommerceHelper::isCompareEnabled())
                                    <a class="add_compare js-add-to-compare-button" data-url="{{ route('public.compare.add', $product->id) }}" href="#" title="{{ __('Compare') }}"><i class="icon-shuffle"></i></a>
                                @endif
                                @if (EcommerceHelper::isWishlistEnabled())
                                    <a class="add_wishlist js-add-to-wishlist-button" href="#" data-url="{{ route('public.wishlist.add', $product->id) }}" title="{{ __('Wishlist') }}"><i class="icon-heart"></i></a>
                                @endif
                            </div>
                            <br>
                            <div class="success-message text-success" style="display: none;">
                                <span></span>
                            </div>
                            <div class="error-message text-danger" style="display: none;">
                                <span></span>
                            </div>
                        </form>
                    </div>
                    <hr />
                    <ul class="product-meta">
                        <li id="product-sku" @if (!$product->sku) style="display: none" @endif>{{ __('SKU') }}: <span>{{ $product->sku }}</span></li>
                        @if ($product->categories()->exists())
			                <li>{{ __('Category') }}:
                                @foreach ($product->categories()->get() as $category)
                                    <a href="{{ $category->url }}">{{ $category->name }}</a>@if (!$loop->last),@endif
                                @endforeach
                            </li>
			            @endif
                        @if (!$product->tags->isEmpty())
                            <li>{{ __('Tags') }}:
                                @foreach ($product->tags as $tag)
                                    <a href="{{ $tag->url }}" rel="tag">{{ $tag->name }}</a>@if (!$loop->last),@endif
                                @endforeach
                            </li>
                        @endif
                    </ul>

                    <div class="product_share">
                        <span>{{ __('Share') }}:</span>
                        <ul class="social_icons">
                            <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}&title={{ rawurldecode(strip_tags(SeoHelper::getDescription())) }}" target="_blank" title="{{ __('Share on Facebook')
}}"><i class="ion-social-facebook"></i></a></li>
                            <li><a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode(strip_tags(SeoHelper::getDescription())) }}" target="_blank" title="{{ __('Share on Twitter') }}">
                                    <i class="ion-social-twitter"></i></a></li>
                            <li><a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&summary={{ rawurldecode(strip_tags(SeoHelper::getDescription())) }}&source=Linkedin" title="{{ __('Share on
Linkedin') }}"
target="_blank"><i class="ion-social-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="large_divider clearfix"></div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="tab-style3">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="description-tab" data-toggle="tab" href="#description" role="tab" aria-controls="description" aria-selected="true">{{ __('Description') }}</a>
                        </li>
                        @if (EcommerceHelper::isReviewEnabled())
                            <li class="nav-item">
                                <a class="nav-link" id="reviews-tab" data-toggle="tab" href="#reviews" role="tab" aria-controls="reviews" aria-selected="false">{{ __('Reviews') }} ({{ $product->reviews_count }})</a>
                            </li>
                        @endif
                        @if (is_plugin_active('faq'))
                            @if (count($product->faq_items) > 0)
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#tab-faq">{{ __('Questions and Answers') }}</a>
                                </li>
                            @endif
                        @endif
                    </ul>
                    <div class="tab-content shop_info_tab">
                        <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
                            <div id="app" class="ck-content">
                                {!! BaseHelper::clean($product->content) !!}
                            </div>
                            <br />
                            {!! apply_filters(BASE_FILTER_PUBLIC_COMMENT_AREA, null, $product) !!}
                        </div>

                        @if (is_plugin_active('faq') && count($product->faq_items) > 0)
                            <div class="tab-pane fade faqs-list" id="tab-faq">
                                <div class="accordion" id="faq-accordion">
                                    @foreach($product->faq_items as $faq)
                                        <div class="card">
                                            <div class="card-header" id="heading-faq-{{ $loop->index }}">
                                                <h2 class="mb-0">
                                                    <button class="btn btn-link btn-block text-left @if (!$loop->first) collapsed @endif" type="button" data-toggle="collapse" data-target="#collapse-faq-{{ $loop->index }}" aria-expanded="true" aria-controls="collapse-faq-{{ $loop->index }}">
                                                        {!! BaseHelper::clean($faq[0]['value']) !!}
                                                    </button>
                                                </h2>
                                            </div>

                                            <div id="collapse-faq-{{ $loop->index }}" class="collapse @if ($loop->first) show @endif" aria-labelledby="heading-faq-{{ $loop->index }}" data-parent="#faq-accordion">
                                                <div class="card-body">
                                                    {!! BaseHelper::clean($faq[1]['value']) !!}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (EcommerceHelper::isReviewEnabled())
                            <div class="tab-pane fade product-reviews-container" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                                @include('plugins/ecommerce::themes.includes.reviews')
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Price-history-section -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
                        <h3 class="card-title h5 mb-0">{{ __('Price History') }}</h3>
                        <div class="chart-controls d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <label class="me-2 text-muted">{{ __('View:') }}</label>
                                <select id="timeRangeSelector" class="form-select form-select-sm me-3">
                                    <option value="all" selected>{{ __('All Time') }}</option>
                                    <option value="1year">{{ __('Last Year') }}</option>
                                    <option value="6months">{{ __('Last 6 Months') }}</option>
                                    <option value="3months">{{ __('Last 3 Months') }}</option>
                                    <option value="1month">{{ __('Last Month') }}</option>
                                </select>
                                <select id="groupingSelector" class="form-select form-select-sm">
                                    <option value="month">{{ __('Monthly') }}</option>
                                    <option value="week">{{ __('Weekly') }}</option>
                                    <option value="day" selected>{{ __('Daily') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-4 px-4 pb-3">
                        <div id="priceHistoryChart"></div>
                    </div>
                    <div class="card-footer bg-white py-3">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="price-stat">
                                    <div class="text-muted small mb-1">{{ __('Current Price') }}</div>
                                    <div class="h5 mb-0 text-primary fw-bold" id="currentPrice">{{ format_price($product->price) }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="price-stat">
                                    <div class="text-muted small mb-1">{{ __('Average Price') }}</div>
                                    <div class="h5 mb-0 fw-bold" id="averagePrice">{{ __('Loading...') }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="price-stat">
                                    <div class="text-muted small mb-1">{{ __('Lowest Price') }}</div>
                                    <div class="h5 mb-0 fw-bold" id="lowestPrice">{{ __('Loading...') }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="price-stat">
                                    <div class="text-muted small mb-1">{{ __('Price Change') }}</div>
                                    <div class="h5 mb-0 fw-bold" id="priceChange">{{ __('Loading...') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @php
            $crossSellProducts = get_cross_sale_products($product);
        @endphp
        @if (count($crossSellProducts) > 0)
            <div class="row">
                <div class="col-12">
                    <div class="small_divider"></div>
                    <div class="divider"></div>
                    <div class="medium_divider"></div>
                </div>
            </div>
            <div class="row shop_container grid">
                <div class="col-12">
                    <div class="heading_s1">
                        <h3>{{ __('Frequently Bought Together') }}</h3>
                    </div>
                    <div class="releted_product_slider carousel_slider owl-carousel owl-theme" data-margin="20" data-responsive='{"0":{"items": "1"}, "481":{"items": "2"}, "768":{"items": "3"}, "1199":{"items": "4"}}'>
                        @foreach ($crossSellProducts as $crossSellProduct)
                            {!! Theme::partial('product-item-grid', ['product' => $crossSellProduct]) !!}
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="row shop_container grid">
            <div class="col-12">
                <div class="heading_s1">
                    <h3>{{ __('Related Products') }}</h3>
                </div>
                <div class="releted_product_slider carousel_slider owl-carousel owl-theme" data-margin="20" data-responsive='{"0":{"items": "1"}, "481":{"items": "2"}, "768":{"items": "3"}, "1199":{"items": "4"}}'>
                    @php
                        $relatedProducts = get_related_products($product);
                    @endphp
                    @if (!empty($relatedProducts))
                        @foreach ($relatedProducts as $related)
                            {!! Theme::partial('product-item-grid', ['product' => $related]) !!}
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Google Charts -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
google.charts.load('current', {'packages':['corechart']});
google.charts.setOnLoadCallback(initChart);

let priceHistoryData = [];
let chart;
let options;

function initChart() {
    fetchPriceHistoryData().then(() => {
        drawPriceHistoryChart('all', 'day');
    });

    document.getElementById('timeRangeSelector').addEventListener('change', function() {
        animateChartTransition(this.value, document.getElementById('groupingSelector').value);
    });

    document.getElementById('groupingSelector').addEventListener('change', function() {
        animateChartTransition(document.getElementById('timeRangeSelector').value, this.value);
    });
}

function fetchPriceHistoryData() {
    return fetch('{{ route('public.ajax.product-price-history', ['id' => $product->id]) }}')
        .then(response => response.json())
        .then(data => {
            priceHistoryData = data.map(item => ({
                date: new Date(item.date),
                price: parseFloat(item.price)
            }));
            updatePriceStatistics(priceHistoryData);
        });
}

function drawPriceHistoryChart(timeRange, grouping) {
    const data = new google.visualization.DataTable();
    data.addColumn('date', 'Date');
    data.addColumn('number', 'Price');
    data.addColumn({type: 'string', role: 'tooltip', p: {html: true}});

    let filteredData = filterDataByTimeRange(priceHistoryData, timeRange);
    let groupedData = groupDataBy(filteredData, grouping);
    
    const rows = groupedData.map(item => [
        item.date,
        item.price,
        createTooltip(item.date, item.price)
    ]);

    data.addRows(rows);

    options = {
        title: '',
        curveType: 'none',
        legend: { position: 'none' },
        chartArea: { 
            width: '95%',
            height: '85%',
            left: '4%',
            top: '4%',
            backgroundColor: {
                fill: '#fff',
                opacity: 100
            }
        },
        backgroundColor: { fill: 'transparent' },
        colors: ['#146cda'],
        lineWidth: 1.5,
        pointSize: 2,
        pointShape: 'circle',
        animation: {
            startup: true,
            duration: 1000,
            easing: 'out',
        },
        vAxis: {
            format: '₹#,###',
            gridlines: { 
                color: '#f0f0f0',
                count: 4
            },
            minorGridlines: { count: 0 },
            viewWindow: {
                min: Math.min(...groupedData.map(d => d.price)) * 0.95,
                max: Math.max(...groupedData.map(d => d.price)) * 1.05
            },
            textPosition: 'out',
            textStyle: {
                color: '#666',
                fontSize: 11
            },
            baselineColor: '#f0f0f0'
        },
        hAxis: {
            format: getDateFormat(grouping),
            gridlines: { 
                color: '#f0f0f0',
                count: 6
            },
            minorGridlines: { count: 0 },
            textPosition: 'out',
            slantedText: true,
            slantedTextAngle: 30,
            textStyle: {
                color: '#666',
                fontSize: 11
            }
        },
        series: {
            0: {
                lineDashStyle: [0, 0],
                lineWidth: 1.5,
                areaOpacity: 0.1,
                area: true,
                fill: '#e8f2ff',
                fillOpacity: 0.6,
                color: '#146cda',
                areaColor: '#e8f2ff'
            }
        },
        crosshair: {
            trigger: 'both',
            orientation: 'vertical',
            color: '#146cda',
            opacity: 0.1
        },
        explorer: {
            actions: ['dragToZoom', 'rightClickToReset'],
            axis: 'horizontal',
            keepInBounds: true,
            maxZoomIn: 4.0
        },
        tooltip: {
            isHtml: true,
            trigger: 'both'
        }
    };

    if (!chart) {
        chart = new google.visualization.AreaChart(document.getElementById('priceHistoryChart'));
    }
    
    // Draw with animation
    chart.draw(data, options);
}

function filterDataByTimeRange(data, timeRange) {
    if (timeRange === 'all') return data;
    
    const now = new Date();
    let monthsAgo;
    switch (timeRange) {
        case '1month': monthsAgo = 1; break;
        case '3months': monthsAgo = 3; break;
        case '6months': monthsAgo = 6; break;
        case '1year': monthsAgo = 12; break;
        default: return data;
    }
    
    const cutoffDate = new Date(now.setMonth(now.getMonth() - monthsAgo));
    return data.filter(item => item.date >= cutoffDate);
}

function groupDataBy(data, grouping) {
    if (grouping === 'day' || data.length === 0) return data;
    
    const groups = new Map();
    
    data.forEach(item => {
        const key = getGroupKey(item.date, grouping);
        if (!groups.has(key)) {
            groups.set(key, {
                date: item.date,
                prices: [],
                min: item.price,
                max: item.price
            });
        }
        const group = groups.get(key);
        group.prices.push(item.price);
        group.min = Math.min(group.min, item.price);
        group.max = Math.max(group.max, item.price);
    });
    
    return Array.from(groups.values()).map(group => ({
        date: group.date,
        price: group.prices.reduce((a, b) => a + b) / group.prices.length,
        min: group.min,
        max: group.max
    })).sort((a, b) => a.date - b.date);
}

function getGroupKey(date, grouping) {
    if (grouping === 'month') {
        return `${date.getFullYear()}-${date.getMonth()}`;
    }
    // Weekly grouping
    const weekNumber = Math.floor((date - new Date(date.getFullYear(), 0, 1)) / (7 * 24 * 60 * 60 * 1000));
    return `${date.getFullYear()}-${weekNumber}`;
}

function getDateFormat(grouping) {
    switch(grouping) {
        case 'day': return 'MMM d, yyyy';
        case 'week': return 'MMM d, yyyy';
        case 'month': return 'MMM yyyy';
        default: return 'MMM d, yyyy';
    }
}

function createTooltip(date, price) {
    const formattedDate = date.toLocaleDateString('en-IN', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
    const formattedPrice = new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        maximumFractionDigits: 0
    }).format(price);

    return '<div class="chart-tooltip">' +
           '<div class="tooltip-date">' + formattedDate + '</div>' +
           '<div class="tooltip-price">' + formattedPrice + '</div>' +
           '</div>';
}

function animateChartTransition(timeRange, grouping) {
    const chartElement = document.getElementById('priceHistoryChart');
    chartElement.style.transition = 'opacity 0.3s ease';
    chartElement.style.opacity = '0.5';
    
    setTimeout(() => {
        drawPriceHistoryChart(timeRange, grouping);
        chartElement.style.opacity = '1';
    }, 300);
}

function updatePriceStatistics(data) {
    if (data.length === 0) return;
    
    const currentPrice = data[data.length - 1].price;
    const avgPrice = data.reduce((sum, item) => sum + item.price, 0) / data.length;
    const lowestPrice = Math.min(...data.map(item => item.price));
    const firstPrice = data[0].price;
    const priceChange = ((currentPrice - firstPrice) / firstPrice) * 100;
    
    // Animate the price updates
    animateNumberChange('averagePrice', avgPrice);
    animateNumberChange('lowestPrice', lowestPrice);
    animateNumberChange('priceChange', `${priceChange >= 0 ? '+' : ''}${priceChange.toFixed(1)}%`);
    
    // Set the class for price change
    document.getElementById('priceChange').className = priceChange >= 0 ? 'mb-0 text-success' : 'mb-0 text-danger';
}

function animateNumberChange(elementId, newValue) {
    const element = document.getElementById(elementId);
    
    // Skip animation if it's the loading placeholder
    if (element.textContent === 'Loading...') {
        if (elementId !== 'priceChange') {
            element.textContent = formatPrice(newValue);
        } else {
            element.textContent = newValue;
        }
        return;
    }
    
    // Apply a quick fade effect
    element.style.transition = 'opacity 0.2s ease';
    element.style.opacity = '0.2';
    
    setTimeout(() => {
        if (elementId !== 'priceChange') {
            element.textContent = formatPrice(newValue);
        } else {
            element.textContent = newValue;
        }
        element.style.opacity = '1';
    }, 200);
}

function formatPrice(price) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        maximumFractionDigits: 0
    }).format(price);
}

// Handle window resize
window.addEventListener('resize', () => {
    if (chart && options) {
        chart.draw(chart.getDataTable(), options);
    }
});
</script>

<style>
#priceHistoryChart {
    height: 400px;
    width: 100%;
    margin: 0;
    background: transparent;
}

.chart-tooltip {
    background: white;
    padding: 8px 12px;
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: 4px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.tooltip-date {
    color: #666;
    font-size: 12px;
    margin-bottom: 4px;
}

.tooltip-price {
    color: #146cda;
    font-size: 14px;
    font-weight: 600;
}

.price-stat {
    padding: 10px 15px;
    border-radius: 8px;
    transition: all 0.4s ease;
}

.price-stat:hover {
    background-color: rgba(20, 108, 218, 0.05);
    transform: translateY(-2px);
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.chart-controls select {
    border: 1px solid #dee2e6;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 14px;
    min-width: 130px;
    background-color: white;
    cursor: pointer;
    transition: all 0.2s;
}

.chart-controls select:hover {
    border-color: #adb5bd;
}

.chart-controls select:focus {
    border-color: #146cda;
    outline: none;
    box-shadow: 0 0 0 2px rgba(20, 108, 218, 0.1);
}

.card-header {
    background-color: #f8f9fa !important;
    border-bottom: 1px solid #eee;
}

.card-footer {
    border-top: 1px solid #eee;
    background-color: white !important;
}

.form-select-sm {
    padding-top: 0.4rem;
    padding-bottom: 0.4rem;
}
</style>
