@php
    $hasOffer = !empty($cart['offer_code']);
    $testConfig = $cart['test_config'] ?? \App\Support\DemoDrawerVariant::testConfig();
    $hideYmalMobile = !empty($testConfig['hide_ymal_mobile']);
    $showRootBoost = !empty($testConfig['show_root_boost'])
        && empty($cart['is_empty'])
        && empty($cart['root_boost']['in_basket']);
    $showSecondaryCta = !empty($testConfig['show_secondary_cta']);
    $primaryCta = match ($testConfig['primary_cta'] ?? 'checkout') {
        'basket' => 'basket',
        'split' => 'split',
        default => 'checkout',
    };
    $offerMode = $testConfig['offer_code_mode'] ?? 'visible';
    $showClub = !empty($testConfig['show_club'])
        && ! $cart['club_member']
        && ! $cart['club_in_cart']
        && ($cart['club_savings'] ?? 0) > 0;
    $showClubSavings = ($cart['club_member'] || $cart['club_in_cart']) && ($cart['club_member_savings'] ?? 0) > 0;
    $offerDiscount = (float) ($cart['offer_discount'] ?? 0);
    $showReco = $cart['show_upsells'] ?? false;
    $showRecoInline = $showReco && ! $hideYmalMobile;
    $isEmpty = !empty($cart['is_empty']);
    $drawerV30 = !empty($drawerVariant30);
    $drawerV40 = !empty($cart['feedback_v40']);
    $showWelcomeBack = !empty($cart['show_welcome_back']);
    $totalRowLabel = $drawerV30 ? 'Order Total' : 'Total';
    $drawerExtraClass = \App\Support\DemoDrawerVariant::drawerClass();
@endphp

<div class="yg-drawer yg-drawer--v2 @if(!empty($drawerVariant21)) yg-drawer--v-2-1 @if($showClubSavings || !empty($cart['club_in_cart'])) yg-drawer--v-2-1-club @endif @endif @if($drawerV30) yg-drawer--v-3-0 @endif @if($drawerV40) yg-drawer--v-4-0 @endif @if($cart['wide_drawer']) yg-drawer--wide @endif @if(!$cart['show_free_delivery_bar']) yg-drawer--no-delivery @endif @if(!$showReco) yg-drawer--no-reco @endif @if($isEmpty) yg-drawer--empty @endif {{ $drawerExtraClass }}" id="yg-cart-drawer" style="--yg-drawer-w: {{ (int) ($cart['drawer_width'] ?? 495) }}px;" role="dialog" aria-modal="true" aria-labelledby="yg-drawer-title" hidden>
    <div class="yg-drawer__overlay" data-drawer-close></div>

    <div class="yg-drawer__stage" id="yg-drawer-stage">
        @if($showReco)
        <aside class="yg-extend yg-extend--reco yg-reco--{{ ($cart['reco_variant'] ?? 'rows') === 'tiles' ? 'tiles' : 'rows' }}" id="yg-reco-panel" hidden aria-label="Recommendations">
            <button type="button" class="yg-extend__close" data-extend-close aria-label="Close recommendations">@include('demo.partials.icon', ['name' => 'close'])</button>
            <div class="yg-extend__body-reco">
                <div class="yg-extend__inner yg-extend__inner--reco">
                    <h2 class="yg-reco-panel__title">You may also like</h2>
                    <ul class="yg-reco-panel__list">
                        @foreach($cart['upsells'] as $upsell)
                        <li class="yg-reco-card">
                            <div class="yg-reco-card__media">
                                <img class="yg-reco-card__img" src="{{ asset($upsell['image']) }}" alt="" width="120" height="120" loading="lazy">
                            </div>
                            <div class="yg-reco-card__info">
                                <p class="yg-reco-card__sku">Product No. <strong>{{ $upsell['sku'] }}</strong></p>
                                <p class="yg-reco-card__name">{{ $upsell['name'] }}</p>
                                @if(!empty($upsell['variant']))
                                <p class="yg-reco-card__variant">{{ $upsell['variant'] }}</p>
                                @endif
                            </div>
                            <p class="yg-reco-card__price">
                                <span class="yg-reco-card__amount">@if(!empty($upsell['from']))<span class="yg-reco-card__from">From</span> @endif£{{ number_format($upsell['price'], 2) }}</span>
                                @if(!empty($upsell['was_price']))
                                <span class="yg-reco-card__was">was <s>£{{ number_format($upsell['was_price'], 2) }}</s></span>
                                @endif
                            </p>
                            <button type="button"
                                class="yg-reco-card__add yg-reco-card__add--icon @if(!empty($upsell['in_basket'])) is-added @endif"
                                data-reco-add="{{ $upsell['sku'] ?? '' }}"
                                data-reco-name="{{ $upsell['name'] }}"
                                aria-label="{{ !empty($upsell['in_basket']) ? 'Added to basket' : 'Add to basket' }}: {{ $upsell['name'] }}"
                                @if(!empty($upsell['in_basket'])) disabled @endif>
                                <svg class="yg-reco-card__icon yg-reco-card__icon--add" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 9.5h17l-1.6 9.2a1.5 1.5 0 0 1-1.5 1.3H6.6a1.5 1.5 0 0 1-1.5-1.3L3.5 9.5Z"/><path d="M8 9.5 11 4M16 9.5 13 4"/><path d="M12 12.5v5M9.5 15h5"/></svg>
                                <svg class="yg-reco-card__icon yg-reco-card__icon--added" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                                <span class="yg-reco-card__add-label">{{ !empty($upsell['in_basket']) ? 'Added' : 'Add' }}</span>
                            </button>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <footer class="yg-reco-sheet__footer">
                <button type="button" class="yg-reco-sheet__checkout" data-reco-checkout>Continue to checkout</button>
                <button type="button" class="yg-reco-sheet__dismiss" data-extend-close>
                    <span class="yg-reco-sheet__dismiss--mobile">No thanks</span>
                    <span class="yg-reco-sheet__dismiss--desktop">Hide recommendations</span>
                </button>
            </footer>
        </aside>
        @endif

        <div class="yg-drawer__panel-slot">
            @if($showReco)
            <div class="yg-drawer__rail" aria-label="Recommendations">
                <button type="button" class="yg-side-tab yg-side-tab--reco" data-extend-open="reco" aria-expanded="false">
                    <span class="yg-side-tab__icon" aria-hidden="true">›</span>
                    <span class="yg-side-tab__label">Recommendations</span>
                </button>
            </div>
            @endif

            <div class="yg-drawer__panel">
            <header class="yg-drawer__header">
                <div class="yg-drawer__heading">
                    <h2 class="yg-drawer__title" id="yg-drawer-title">Your Basket</h2>
                </div>
                <button type="button" class="yg-drawer__close" data-drawer-close aria-label="Close basket">@include('demo.partials.icon', ['name' => 'close'])</button>
            </header>

            <div class="yg-drawer__body">
                @if($showWelcomeBack && !$isEmpty)
                <div class="yg-drawer__returning-note" role="status" aria-live="polite">
                    <span class="yg-drawer__returning-note-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M10 6v4.5l2.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <p class="yg-drawer__returning-note-text">
                        <strong>Welcome back.</strong>
                        These items were saved in your basket from a previous visit.
                    </p>
                    <button
                        type="button"
                        class="yg-drawer__returning-note-dismiss"
                        data-dismiss-returning-note
                        aria-label="Dismiss welcome message"
                    >@include('demo.partials.icon', ['name' => 'close', 'width' => 14, 'height' => 14])</button>
                </div>
                @endif

                @if($cart['show_free_delivery_bar'])
                <div
                    class="yg-delivery-bar @if($cart['gift_qualified']) yg-delivery-bar--qualified @endif"
                    role="status"
                    aria-live="polite"
                    style="--yg-delivery-milestone: {{ $cart['gift_milestone_percent'] }}%;"
                >
                    <div class="yg-delivery-bar__inner">
                        <p class="yg-delivery-bar__msg">
                            @if($cart['gift_qualified'])
                            You&rsquo;ve unlocked <strong>free delivery</strong>!
                            @else
                            You&rsquo;re <strong>£{{ number_format($cart['gift_spend_more'], 2) }}</strong> away from free delivery
                            @endif
                        </p>
                        <div class="yg-delivery-bar__track" aria-hidden="true">
                            <div class="yg-delivery-bar__fill" style="width: {{ $cart['gift_progress_percent'] }}%"></div>
                            <span class="yg-delivery-bar__milestone" aria-hidden="true"></span>
                        </div>
                        <div class="yg-delivery-bar__labels" aria-hidden="true">
                            <span>£0</span>
                            <span class="yg-delivery-bar__label-milestone">£{{ number_format($cart['gift_progress_milestone'], 0) }}</span>
                            <span>£{{ number_format($cart['gift_progress_max'], 0) }}</span>
                        </div>
                    </div>
                </div>
                @endif

                @if($isEmpty)
                <div class="yg-drawer__empty">
                    <p class="yg-drawer__empty-msg">Your basket is empty</p>
                </div>
                @else
                <ul class="yg-drawer__items">
                    @foreach($cart['items'] as $item)
                    <li class="yg-item @if(!empty($item['is_club'])) yg-item--club @endif" data-sku="{{ $item['sku'] }}">
                        @php $productUrl = $item['url'] ?? route('demo.pdp'); @endphp
                        <a class="yg-item__img-link" href="{{ $productUrl }}">
                            <img class="yg-item__img" src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" width="88" height="88" loading="lazy">
                        </a>
                        <div class="yg-item__main">
                            <p class="yg-item__sku">Product No. <strong>{{ $item['sku'] }}</strong></p>
                            <a class="yg-item__name" href="{{ $productUrl }}">{{ $item['name'] }}</a>
                            @if(!empty($item['variant']))
                            <p class="yg-item__variant">{{ $item['variant'] }}</p>
                            @endif
                            <div class="yg-item__foot">
                                <div class="yg-item__controls">
                                    @php $qtyIsOne = (int) ($item['qty'] ?? 1) <= 1; @endphp
                                    <div class="yg-qty">
                                        @if(!empty($item['is_club']) || $qtyIsOne)
                                        {{-- Qty of 1: "−" removes the line --}}
                                        <button type="button" class="yg-qty__btn yg-qty__btn--remove" data-remove="{{ $item['sku'] }}" aria-label="Remove {{ $item['name'] }}">@include('demo.partials.icon', ['name' => 'minus'])</button>
                                        @else
                                        <button type="button" class="yg-qty__btn" data-qty-minus="{{ $item['sku'] }}" aria-label="Decrease quantity" @if(!empty($item['is_club'])) hidden @endif>@include('demo.partials.icon', ['name' => 'minus'])</button>
                                        @endif
                                        <input
                                            type="number"
                                            class="yg-qty__input"
                                            data-qty-input="{{ $item['sku'] }}"
                                            value="{{ $item['qty'] }}"
                                            min="0"
                                            max="999"
                                            inputmode="numeric"
                                            aria-label="Quantity for {{ $item['name'] }}"
                                            @if(!empty($item['is_club'])) readonly tabindex="-1" @endif
                                        >
                                        @if(!empty($item['is_club']))
                                        {{-- Club membership is one per order: "+" shown for consistency but disabled --}}
                                        <button type="button" class="yg-qty__btn yg-qty__btn--disabled" disabled aria-disabled="true" aria-label="Club membership is limited to one">@include('demo.partials.icon', ['name' => 'plus'])</button>
                                        @else
                                        <button type="button" class="yg-qty__btn" data-qty-plus="{{ $item['sku'] }}" aria-label="Increase quantity">@include('demo.partials.icon', ['name' => 'plus'])</button>
                                        @endif
                                    </div>
                                </div>
                                @php
                                    $lineQty = max(1, (int) ($item['qty'] ?? 1));
                                    $lineNow = (float) ($item['line_total'] ?? (($item['unit_price'] ?? $item['price']) * $lineQty));
                                    $lineWas = round((float) ($item['was_price'] ?? 0) * $lineQty, 2);
                                    $isClubPriced = empty($item['is_club']) && (float) ($item['club_saving'] ?? 0) > 0;
                                @endphp
                                <div class="yg-item__price">
                                    <span class="yg-item__now">£{{ number_format($lineNow, 2) }}</span>
                                    @if($isClubPriced)
                                    <span class="yg-item__club-price">Club price</span>
                                    @endif
                                    <span class="yg-item__was-line">was <span class="yg-item__was">£{{ number_format($lineWas, 2) }}</span></span>
                                    @php $lineSaving = (float) ($item['line_saving'] ?? 0); @endphp
                                    @if($lineSaving > 0)
                                    <span class="yg-item__saving">
                                        <span class="yg-item__saving-label">Saving</span>
                                        <span class="yg-item__saving-amount">£{{ number_format($lineSaving, 2) }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>

                @if($showRecoInline)
                @include('demo.partials.reco-inline', ['upsells' => $cart['upsells']])
                @endif
                @endif
            </div>

            <div class="yg-drawer__summary">
                @if($showClub)
                {{-- Club bar: logo + one-sentence offer. Only the CTA is clickable: it adds the £10 auto-renewal membership straight to the basket. --}}
                <div class="yg-club-bar yg-club-bar--add" role="group" aria-label="YouGarden Discount Club">
                    <div class="yg-club-bar__info">
                        <img class="yg-club-bar__logo" src="{{ asset('ce/basket-club/assets/yg-club-logo.png') }}" alt="YouGarden Discount Club" width="368" height="274">
                        <p class="yg-club-bar__text">Join the Club &amp; <span class="yg-club-bar__save">Save £{{ number_format($cart['club_savings'], 2) }} Today!</span></p>
                    </div>
                    <button type="button" class="yg-club-bar__btn yg-drawer-cta" data-club-add data-club-sku="{{ \App\Services\DemoCart::CLUB_SKU_AUTO }}" aria-label="Add YouGarden Discount Club membership, £{{ number_format($cart['club_price'], 0) }} a year, to basket">Add to basket</button>
                </div>
                @endif

                @if($showRootBoost)
                @include('demo.partials.root-boost', ['cart' => $cart])
                @endif

                <div class="yg-drawer__summary-inner">
                @include('demo.partials.codes', [
                    'cart' => $cart,
                    'hasOffer' => $hasOffer,
                    'offerMode' => $offerMode,
                ])

                <div class="yg-totals">
                    @unless($drawerV30)
                    <div class="yg-totals__mobile-breakdown">
                        <details class="yg-breakdown" aria-label="Order breakdown">
                            <summary class="yg-breakdown__summary">
                                <span class="yg-breakdown__label">Order summary</span>
                                <span class="yg-breakdown__meta">
                                    <span class="yg-breakdown__toggle">View</span>
                                    <span class="yg-breakdown__chev" aria-hidden="true">▾</span>
                                </span>
                            </summary>
                            <div class="yg-breakdown__content">
                                <div class="yg-totals__row"><span>Subtotal</span><span>£{{ number_format($cart['subtotal'], 2) }}</span></div>
                                @if($hasOffer)
                                    @if($offerDiscount > 0)
                                    <div class="yg-totals__row yg-totals__row--promo"><span>Offer discount</span><span>−£{{ number_format($offerDiscount, 2) }}</span></div>
                                    @endif
                                @endif
                            </div>
                        </details>
                    </div>
                    @endunless

                    @if(empty($drawerVariant21))
                    @include('demo.partials.drawer-subtotal')
                    @else
                    @include('demo.partials.drawer-subtotal', [
                        'slotClass' => 'yg-subtotal-slot--desktop',
                        'rowClass' => 'yg-totals__row--total-desktop',
                    ])
                    @endif
                </div>
                </div>
                @if($showClubSavings && !empty($drawerVariant21))
                <div class="yg-club-savings-strip" role="status" aria-label="Club member savings">
                    <span class="yg-club-savings-strip__label">Club saving</span>
                    <span class="yg-club-savings-strip__amount">£{{ number_format($cart['club_member_savings'], 2) }}</span>
                </div>
                <div class="yg-club-savings-banner yg-club-savings-banner--v21-desktop" role="status" aria-label="Club member savings">
                    <div class="yg-club-savings-banner__head">
                        <p class="yg-club-savings-banner__label">Your Club Member Saving Is:</p>
                    </div>
                    <div class="yg-club-savings-banner__body">
                        <p class="yg-club-savings-banner__amount">£{{ number_format($cart['club_member_savings'], 2) }}</p>
                    </div>
                </div>
                @elseif($showClubSavings)
                <div class="yg-club-savings-banner" role="status" aria-label="Club member savings">
                    <div class="yg-club-savings-banner__head">
                        <p class="yg-club-savings-banner__label">Your Club Member Saving Is:</p>
                    </div>
                    <div class="yg-club-savings-banner__body">
                        <p class="yg-club-savings-banner__amount">£{{ number_format($cart['club_member_savings'], 2) }}</p>
                    </div>
                </div>
                @endif
                @if(!empty($drawerVariant21))
                <div class="yg-drawer__summary-total yg-drawer__summary-total--v21-mobile @if($showClubSavings) yg-drawer__summary-total--after-club @endif">
                    @include('demo.partials.drawer-subtotal')
                </div>
                @endif
            </div>

            <footer class="yg-drawer__footer @if($primaryCta === 'split') yg-drawer__footer--split @elseif($showSecondaryCta) yg-drawer__footer--dual @endif">
                @if($primaryCta === 'split')
                <button type="button" class="yg-checkout yg-checkout--split yg-checkout--secondary" data-view-basket>
                    <span class="yg-checkout__label">View Basket</span>
                </button>
                <button type="button" class="yg-checkout yg-checkout--split">
                    <span class="yg-checkout__label">Checkout</span>
                </button>
                @elseif($primaryCta === 'basket')
                <button type="button" class="yg-checkout" data-view-basket>
                    <span class="yg-checkout__label">View Basket</span>
                </button>
                @else
                <button type="button" class="yg-checkout">
                    <span class="yg-checkout__label yg-checkout__label--mobile">Checkout</span>
                    <span class="yg-checkout__label yg-checkout__label--desktop">Proceed to Checkout</span>
                </button>
                @endif
                @if($showSecondaryCta)
                <a href="{{ route('demo.basket') }}" class="yg-basket-link" data-view-basket>
                    View Basket
                </a>
                @endif
            </footer>
            </div>
        </div>
    </div>
</div>
