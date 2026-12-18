{{-- Mini basket (header v2): trigger opens the drawer; hover shows the preview card when Prototype tools → mini basket is on.
     Previous version: mini-basket.backup-pre-header-v2.blade.php --}}
@php
    $miniItems = $cart['items'] ?? [];
    $miniCount = (int) ($cart['item_count'] ?? 0);
    $miniTotal = (float) ($cart['basket_total'] ?? 0);
    $miniEmpty = $miniCount < 1 || empty($miniItems);
@endphp
<div class="yg-mini-basket" data-mini-basket>
    <button
        type="button"
        class="yh__util yh__util--basket"
        data-mini-basket-trigger
        data-open-drawer
        aria-label="Your basket, {{ $miniCount }} item(s), £{{ number_format($miniTotal, 2) }}"
        aria-haspopup="true"
        aria-expanded="false"
        aria-controls="yg-mini-basket-panel"
    >
        <span class="yh__ico yh__ico--basket" aria-hidden="true">
            <img
                src="{{ asset('images/icons/icon-wheelbarrow.png') }}?v={{ \App\Support\AssetVersion::of('images/icons/icon-wheelbarrow.png') }}"
                alt=""
                width="38"
                height="32"
            >
            <span class="yh__badge yh__badge--mobile js-header-cart-count" @if ($miniCount < 1) hidden @endif>{{ $miniCount }}</span>
        </span>
        <span class="yh__util-text">
            <span class="yh__util-label">Your Basket</span>
            <span class="yh__util-sub"><span class="yh__util-count"><span data-header-item-count>{{ $miniCount }}</span> <span data-header-item-word>{{ $miniCount === 1 ? 'item' : 'items' }}</span></span>£<span id="topbar-cart-total">{{ number_format($miniTotal, 2) }}</span></span>
        </span>
    </button>

    <div
        class="yg-mini-basket__panel"
        id="yg-mini-basket-panel"
        data-mini-basket-panel
        hidden
        role="region"
        aria-label="Basket preview"
    >
        <span class="yg-mini-basket__caret" aria-hidden="true"></span>
        <div class="yg-mini-basket__card">
            <div class="yg-mini-basket__head">
                <p class="yg-mini-basket__heading">Your basket</p>
                <p class="yg-mini-basket__count">
                    <span id="yg-mini-basket-count-label">{{ $miniCount }}</span> item(s)
                </p>
            </div>
            <div class="yg-mini-basket__scroll" data-mini-basket-scroll>
                @if ($miniEmpty)
                    <p class="yg-mini-basket__empty" data-mini-basket-empty>Your basket is empty</p>
                @else
                    <ul class="yg-mini-basket__list" data-mini-basket-list>
                        @foreach ($miniItems as $item)
                            @php
                                $itemUrl = $item['url'] ?? route('demo.pdp');
                            @endphp
                            <li class="yg-mini-basket__item" data-sku="{{ $item['sku'] }}">
                                <a class="yg-mini-basket__img-link" href="{{ $itemUrl }}" aria-label="{{ $item['name'] }}">
                                    <img
                                        class="yg-mini-basket__img"
                                        src="{{ asset($item['image']) }}"
                                        alt=""
                                        width="56"
                                        height="56"
                                        loading="lazy"
                                    >
                                </a>
                                <div class="yg-mini-basket__meta">
                                    <p class="yg-mini-basket__name">
                                        <a class="yg-mini-basket__name-link" href="{{ $itemUrl }}">{{ $item['name'] }}</a>
                                    </p>
                                    <p class="yg-mini-basket__sku">Product No. <strong>{{ $item['sku'] }}</strong></p>
                                </div>
                                <div class="yg-mini-basket__pricing">
                                    <span class="yg-mini-basket__price">£{{ number_format($item['unit_price'] ?? $item['price'], 2) }}</span>
                                    <span class="yg-mini-basket__qty">Qty {{ $item['qty'] }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="yg-mini-basket__foot">
                <span class="yg-mini-basket__total">
                    Total <strong>£<span data-mini-basket-total>{{ number_format($miniTotal, 2) }}</span></strong>
                </span>
                <button type="button" class="yg-mini-basket__cta" data-open-drawer data-mini-basket-cta>
                    View basket &amp; checkout
                </button>
            </div>
        </div>
    </div>
</div>
