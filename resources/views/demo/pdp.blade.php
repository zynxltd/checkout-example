@extends('demo.layout')

@section('title', $product['page_title'] . ' — YouGarden')
@section('description', $product['seo_description'])

@section('body_class', 'demo-pdp demo-pdp--yg-live')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-live-pdp.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-live-pdp.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-pdp-601.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-pdp-601.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-drawer-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-pdp-plant-calendar.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-pdp-plant-calendar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-pdp-content.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-pdp-content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-pdp-reviews-footer.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-pdp-reviews-footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-shop-pages.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-shop-pages.css') }}">
@endpush

@section('content')
@php
    $defaultVariant = collect($product['variants'])->first(fn ($v) => ! empty($v['default']) && empty($v['out_of_stock']))
        ?? collect($product['variants'])->first(fn ($v) => empty($v['out_of_stock']))
        ?? $product['variants'][0];
    $clubLogo = asset('ce/basket-club/assets/yg-club-logo-pill.png');
    $vimeoId = $product['vimeo_id'] ?? null;
    $alsoBought = $product['also_bought'] ?? [];
@endphp

<div class="demo-site">
    @include('demo.partials.site-chrome', [
        'cart' => $cart,
        'show_trust' => true,
        'search_placeholder' => 'Search plants, trees or outdoor living',
    ])

    <div class="breadcrumb-wrapper">
        <div class="centralWrapper">
            <div id="breadCrumbWrapper" aria-label="Breadcrumb">
                @foreach ($product['breadcrumb'] as $crumb)
                    <div>
                        <a class="breadcrumbs__item__link" href="{{ $crumb['url'] }}"><span class="bcText">{{ $crumb['label'] }}</span></a>
                    </div>
                @endforeach
                <div class="breadcrumbs__item__active">
                    <span class="bcText"><strong>{{ $product['title'] }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    <div class="product-top-wrapper">
        <div class="centralWrapper">
            <div class="images-wrapper{{ count($product['gallery']) < 2 ? ' is-single' : '' }}">
                <div class="main-image-wrapper" id="main-image-wrapper">
                    @if (! empty($product['popular_views']))
                        <div class="demo-live-popular" aria-label="Popular product">
                            <span class="demo-live-popular__label">Popular!</span>
                            <span class="demo-live-popular__count">{{ number_format($product['popular_views']) }} Recently viewed</span>
                        </div>
                    @endif
                    @include('demo.partials.wish-button', ['sku' => $product['sku'], 'name' => $product['title']])
                    <div class="carousel-video-wrapper" id="carousel-video-wrapper"></div>
                    <div class="main-image-carousel slick-initialized" id="main-image-carousel" data-live-main-carousel>
                        <div class="live-pdp-main-track" data-live-main-track>
                            @foreach ($product['gallery'] as $i => $slide)
                                @if (($slide['type'] ?? '') === 'video')
                                    @php $slideVimeo = $slide['vimeo_id'] ?? $vimeoId; @endphp
                                    <div
                                        class="video{{ $i === 0 ? ' is-active' : '' }}"
                                        data-live-main-slide="{{ $i }}"
                                        data-live-video
                                        @if ($slideVimeo)
                                            data-vimeo-id="{{ $slideVimeo }}"
                                            onclick="showVideo('{{ $slideVimeo }}');"
                                        @endif
                                    >
                                        <div class="play-icon"><div class="arrow"></div></div>
                                        <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" loading="{{ $i === 0 ? 'eager' : 'lazy' }}" width="640" height="360">
                                    </div>
                                @else
                                    <div class="{{ $i === 0 ? 'is-active' : '' }}" data-live-main-slide="{{ $i }}">
                                        <img
                                            src="{{ $slide['image'] }}"
                                            alt="{{ $slide['alt'] }}"
                                            title="{{ $product['title'] }}"
                                            class="mainImg"
                                            width="500"
                                            height="500"
                                            loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                                            @if ($i === 0) fetchpriority="high" @endif
                                        >
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <button type="button" class="previous-button" data-live-main-prev aria-label="Previous image">
                            <span>‹</span>
                        </button>
                        <button type="button" class="next-button" data-live-main-next aria-label="Next image">
                            <span>›</span>
                        </button>
                        <ul class="slick-dots" data-live-main-dots aria-label="Product gallery">
                            @foreach ($product['gallery'] as $i => $slide)
                                <li class="{{ $i === 0 ? 'slick-active' : '' }}">
                                    <button type="button" data-live-main-dot="{{ $i }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" aria-label="Gallery slide {{ $i + 1 }}">{{ $i + 1 }}</button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="opt-image-wrapper">
                    <div class="opt-image-carousel slick-initialized" id="opt-image-carousel" data-live-thumb-carousel>
                        <div class="live-pdp-thumb-track" data-live-thumb-track>
                            @foreach ($product['gallery'] as $i => $slide)
                                @if (($slide['type'] ?? '') === 'video')
                                    <button type="button" class="video{{ $i === 0 ? ' is-active' : '' }}" data-live-thumb="{{ $i }}" aria-label="Show video">
                                        <div class="play-icon"><div class="arrow"></div></div>
                                        <img src="{{ $slide['thumb'] ?? $slide['image'] }}" alt="{{ $slide['alt'] }}" width="127" height="71" loading="lazy">
                                    </button>
                                @else
                                    <button type="button" class="{{ $i === 0 ? 'is-active' : '' }}" data-live-thumb="{{ $i }}" aria-label="Show image {{ $i + 1 }}">
                                        <img
                                            src="{{ $slide['thumb'] ?? $slide['image'] }}"
                                            alt="{{ $slide['alt'] }}"
                                            title="{{ $product['title'] }}"
                                            width="127"
                                            height="127"
                                            loading="lazy"
                                        >
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="product-right-wrapper">
                <div class="product-heading-wrapper">
                    <h1>{{ $product['title'] }}</h1>
                    @if ($product['tagline'])<div class="sub-head">{{ $product['tagline'] }}</div>@endif
                </div>
                @if ($product['badge'])
                    @php $badgeAlt = ['NEW' => 'New', 'BESTSELLER' => 'Best seller', 'FREEPP' => 'Free delivery'][pathinfo($product['badge'], PATHINFO_FILENAME)] ?? ''; @endphp
                    <div class="overlay-wrapper"><img src="{{ $product['badge'] }}" alt="{{ $badgeAlt }}" width="130" height="130"></div>
                @endif
                @if ($product['size_guide'])
                    <button type="button" class="demo-size-guide-open" onclick="document.getElementById('size-guide-dialog').showModal()">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M2.5 7.5h19v9h-19zM6.5 7.5v3.5M10 7.5v2.5M13.5 7.5v3.5M17 7.5v2.5"/></svg>
                        <span>What size will they be? <b>Size guide</b></span>
                    </button>
                @endif

                @if ($product['feefo_widget'])
                {{-- Feefo's own widget, as on yougarden.com. The count is read by js/yg-pdp-601.js for the Reviews heading --}}
                <div class="feefo-rating feefo-rating--live" id="feefo-rating">
                    <div class="feefo-product-stars-widget" data-{{ $product['feefo_widget']['kind'] === 'parent' ? 'parent-' : '' }}product-sku="{{ $product['feefo_widget']['code'] }}"></div>
                    <button type="button" class="read" data-scroll-to-reviews>Read all ({{ number_format($product['feefo_widget']['reviews']) }} reviews)</button>
                </div>
                @elseif ($product['reviews'])
                <div class="feefo-rating" id="feefo-rating">
                    @include('demo.partials.feefo-stars', [
                        'rating' => $product['rating'],
                        'reviews' => $product['reviews'],
                    ])
                    <button type="button" class="read" data-scroll-to-reviews>Read reviews</button>
                </div>
                @endif

                <div class="price-wrapper" id="main-from-price" data-live-from-price hidden>
                    <div class="left">
                        <div class="price">From Just <span class="price-text" data-live-from-amount>£{{ number_format($defaultVariant['price'], 2) }}</span></div>
                    </div>
                </div>

                <div class="buy-wrapper">
                    <div class="options-wrapper" id="style-options" data-live-options @if (count($product['variants']) < 2) hidden @endif>
                        <button type="button" class="style-options-head" id="style-options-head" data-live-options-toggle>
                            <span data-live-options-label>{{ $defaultVariant['label'] }} - SKU {{ $defaultVariant['display_sku'] ?? $defaultVariant['sku'] }}</span>
                            <div class="icon" aria-hidden="true">▾</div>
                        </button>
                        <div class="style-options-drop-box" id="style-options-drop-box" data-live-options-box hidden>
                            @foreach ($product['variants'] as $variant)
                                @php
                                    $isOos = ! empty($variant['out_of_stock']);
                                    $isDefault = ($variant['id'] ?? '') === ($defaultVariant['id'] ?? '');
                                @endphp
                                <div
                                    class="option-row{{ $isOos ? ' discont' : '' }}{{ $isDefault ? ' active' : '' }}"
                                    id="option-row-{{ $variant['id'] }}"
                                    @if (! $isOos)
                                        role="button"
                                        tabindex="0"
                                        data-live-option
                                        data-variant-id="{{ $variant['id'] }}"
                                        data-variant-sku="{{ $variant['sku'] }}"
                                        data-variant-label="{{ $variant['label'] }}"
                                        data-variant-price="{{ $variant['price'] }}"
                                        data-variant-was="{{ $variant['was_price'] ?? '' }}"
                                        data-variant-club="{{ $variant['club_price'] ?? round($variant['price'] * 0.85, 2) }}"
                                        data-variant-display-sku="{{ $variant['display_sku'] ?? $variant['sku'] }}"
                                    @endif
                                >
                                    <div class="icon-wrapper">
                                        @unless ($isOos)
                                            <div class="check"><div class="inner"></div></div>
                                        @endunless
                                    </div>
                                    <div class="text-wrapper">
                                        <div class="title">
                                            {{ $variant['label'] }}
                                            <span class="sku">- SKU {{ $variant['display_sku'] ?? $variant['sku'] }}</span>
                                            @if ($isOos)
                                                <span><span class="dash"> - </span> Out of Stock</span>
                                            @elseif (! empty($variant['despatch']))
                                                <span class="preorder-msg"><span class="dash"> - </span>Despatched from <strong>{{ $variant['despatch'] }}</strong></span>
                                            @endif
                                        </div>
                                        <div class="price">
                                            @if (! empty($variant['was_price']))
                                                Just: <span>£{{ number_format($variant['price'], 2) }}</span>
                                                &nbsp;&nbsp;<span class="rrp">RRP £{{ number_format($variant['was_price'], 2) }}</span>
                                                &nbsp;&nbsp;
                                                <span class="saving">You Save <span>£{{ number_format($variant['was_price'] - $variant['price'], 2) }}</span></span>
                                            @else
                                                ONLY: <span>£{{ number_format($variant['price'], 2) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="price-wrapper" id="selected-item-price-wrapper" data-live-selected-price>
                        <div class="left">
                            <div class="pno-wrapper" id="selected-item-pno-title" data-live-selected-title>
                                {{ $defaultVariant['label'] }} | SKU: {{ $defaultVariant['display_sku'] ?? $defaultVariant['sku'] }}
                            </div>
                            <div class="price" id="selected-item-price" data-live-selected-amount>
                                Just <span class="price-text">£{{ number_format($defaultVariant['price'], 2) }}</span>
                            </div>
                        </div>
                        <div class="right">
                            <div class="rrp" id="selected-item-rrp" data-live-selected-rrp></div>
                            <div class="saving" id="selected-item-saving" data-live-selected-saving></div>
                        </div>
                    </div>

                    <div
                        class="club-price-wrapper active"
                        id="club-price-wrapper"
                        data-live-club-price
                        role="button"
                        tabindex="0"
                        aria-haspopup="dialog"
                    >
                        <div class="club-price">
                            Club <span class="member-text">Member </span>Price: <span data-live-club-amount>£{{ number_format($defaultVariant['club_price'] ?? round($defaultVariant['price'] * 0.85, 2), 2) }}</span>
                        </div>
                        <img src="{{ $clubLogo }}" alt="YouGarden Discount Club" width="258" height="71">
                    </div>

                    <div class="qtyBlock">
                        <div class="qtyWrapper">
                            <button type="button" class="qtyMinus" data-live-qty-delta="-1" aria-label="Decrease quantity">−</button>
                            <div class="qtyBox">
                                <label for="Qty-{{ $product['sku'] }}" class="hide">Quantity</label>
                                <input
                                    aria-label="Qty"
                                    type="text"
                                    class="updateQty-input"
                                    id="Qty-{{ $product['sku'] }}"
                                    name="Qty"
                                    value="1"
                                    data-live-qty-input
                                >
                                <span class="visually-hidden" id="demo-pdp-qty" data-live-qty-mirror>1</span>
                            </div>
                            <button type="button" class="qtyPlus" data-live-qty-delta="1" aria-label="Increase quantity">+</button>
                        </div>
                    </div>

                    <div id="buy-button-wrapper">
                        <button
                            type="button"
                            class="buy-button{{ $product['preorder'] && empty($defaultVariant['out_of_stock']) ? ' pre-order-msg' : '' }}"
                            id="demo-add-to-basket"
                            @disabled(! empty($defaultVariant['out_of_stock']))
                            data-pdp-sku="{{ $defaultVariant['sku'] }}"
                            data-pdp-variant="{{ $defaultVariant['label'] }}"
                        >{{ ! empty($defaultVariant['out_of_stock']) ? 'Out of stock' : ($product['preorder'] ? 'Pre order' : 'Add to basket') }}@if ($product['preorder'] && empty($defaultVariant['out_of_stock'])) <span>{{ $product['preorder'] }}</span>@endif</button>
                    </div>
                </div>



                <div class="pp-wrapper">
                    <div class="inner">
                        <p class="demo-pdp-pay-later-live">
                            Pay in 30 days with <strong>PayPal</strong>. Credit subject to status.
                        </p>
                    </div>
                </div>

                @if ($product['features'])
                <h2 class="icons-heading">Key Features</h2>
                <div class="icons-wrapper">
                    <div class="product-features-carousel" id="product-features-carousel" data-live-features>
                        <button type="button" class="previous-button" data-live-features-prev aria-label="Previous features">‹</button>
                        <div class="live-pdp-features-track" data-live-features-track>
                            @foreach ($product['features'] as $feature)
                                <div class="icon">
                                    @if (! empty($feature['img']))
                                        <img src="{{ $feature['img'] }}" alt="{{ $feature['label'] }}" width="100" height="100" loading="lazy">
                                    @endif
                                    <div class="icon-desc">{!! ($feature['html'] ?? e($feature['label'])) !!}</div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="next-button" data-live-features-next aria-label="Next features">›</button>
                    </div>
                </div>
                @endif

                @if (! empty($product['bullet_points']))
                    <div class="points">
                        <ul>
                            @foreach ($product['bullet_points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (count($alsoBought) > 0)
                    <div class="linked-items-wrapper" aria-label="Customers also bought">
                        <div class="linked-heading">Customers Also Bought</div>
                        @foreach ($alsoBought as $item)
                            <div class="linked-item" id="item_{{ $item['sku'] }}">
                                <div class="image-wrapper">
                                    <a href="{{ $item['url'] ?? '#' }}" aria-label="{{ $item['name'] }}">
                                        <img
                                            src="{{ $item['image'] }}"
                                            alt="{{ $item['name'] }}"
                                            width="100"
                                            height="100"
                                            loading="lazy"
                                        >
                                    </a>
                                </div>
                                <div class="text-wrapper">
                                    <div class="title">
                                        {{ $item['name'] }}
                                        @if (! empty($item['variant']))
                                            - {{ $item['variant'] }} -
                                        @endif
                                        <span class="price">£{{ number_format((float) $item['price'], 2) }}</span>
                                    </div>
                                    <div class="pno">Item: {{ $item['sku'] }}</div>
                                </div>
                                <div
                                    class="buy add"
                                    role="button"
                                    tabindex="0"
                                    data-linked-add
                                    data-pdp-sku="{{ $item['sku'] }}"
                                    data-pdp-variant="{{ $item['variant'] ?? '' }}"
                                >ADD</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('demo.partials.club-popup')
    @if ($product['size_guide'])
        @include('demo.partials.size-guide')
    @endif

    <div class="demo-pdp-below-wrap">
        @include('demo.partials.pdp-live-below', ['product' => $product])
    </div>

    {{-- Reviews, then the same footer as every other page --}}
    @include('demo.partials.pdp-reviews-footer', ['product' => ['feefo' => $product['feefo_widget'] ? null : ($product['feefo'] ?? null), 'footer' => null]])
    {{-- yg-pdp-601.js copies these card logos into the Secure checkout row --}}
    <div class="footerMiddle" hidden>
        <div class="footerCards">
            @foreach (['visa', 'amex', 'mastercard', 'paypal', 'amz', 'apple'] as $card)
                <div class="cards footer-sprite {{ $card }}"></div>
            @endforeach
        </div>
    </div>
    @include('demo.partials.live-footer')

    <div class="demo-prototype-stack" id="demo-prototype-stack">
        <button type="button" class="demo-prototype-stack__dock" data-prototype-dock aria-expanded="false" aria-controls="demo-prototype-stack-body">Prototype tools</button>
        <div class="demo-prototype-stack__body" id="demo-prototype-stack-body">
            <div class="demo-prototype-stack__bar">
                <span class="demo-prototype-stack__bar-title">Prototype tools</span>
                <button type="button" class="demo-prototype-stack__minimize" data-prototype-minimize aria-label="Minimise prototype tools">Minimise</button>
            </div>
            <div class="demo-prototype-stack__content">
                @include('demo.partials.prototype-tools-shared')
            </div>
        </div>
    </div>
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>
@endsection

@push('scripts')
    @if ($product['feefo_widget'])
        <script src="https://api.feefo.com/api/javascript/you-garden" async></script>
    @endif
    <script src="{{ asset('js/yg-live-pdp.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-live-pdp.js') }}" defer></script>
    <script src="{{ asset('js/yg-pdp-601.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-pdp-601.js') }}" defer></script>
    <script src="{{ asset('js/demo-prototype-stack.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-prototype-stack.js') }}" defer></script>
@endpush
