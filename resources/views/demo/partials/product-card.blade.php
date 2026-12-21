{{-- Product card for category, search and wishlist pages. $p: App\Cms\Products::card(). Styles: css/campaign-landing.css --}}
@php
    $oos = $p['out_of_stock'];
@endphp
<article
    class="cl-card{{ $oos ? ' is-oos' : '' }}"
    data-cl-card
    @if (! empty($hidden)) hidden @endif
    data-sku="{{ $p['sku'] }}"
    data-tags="{{ implode(' ', $p['tags']) }}"
    data-price="{{ $p['price'] }}"
    data-discount="{{ $p['discount'] }}"
    data-rating="{{ $p['rating'] ?? 0 }}"
    data-order="{{ $p['order'] }}"
    data-name="{{ strtolower($p['name']) }}"
    @foreach (($p['attrs'] ?? []) as $ak => $av) data-attr-{{ $ak }}="{{ implode(' ', (array) $av) }}" @endforeach
    data-oos="{{ $oos ? '1' : '0' }}"
>
    <a class="cl-card__link" href="{{ $p['url'] }}">
        <span class="cl-card__media">
            <img src="{{ str_starts_with($p['image'], 'http') ? $p['image'] : asset($p['image']) }}" alt="{{ $p['name'] }}" width="500" height="500" loading="{{ ! empty($early) ? 'eager' : 'lazy' }}" decoding="async">
            @if (empty($hideBadges))
                @if (! empty($p['flag']))
                    <span class="cl-flag cl-flag--{{ $p['flag']['tone'] }}">{{ $p['flag']['label'] }}</span>
                @endif
                @if ($oos)
                    <span class="cl-roundel cl-roundel--oos">Out of<br>stock</span>
                @elseif ($p['discount'] > 0)
                    <span class="cl-roundel"><strong>{{ $p['discount'] }}%</strong>off</span>
                @endif
            @endif
        </span>
        <span class="cl-card__body">
            @if (! empty($p['meta']))
                <span class="cl-card__meta">{{ $p['meta'] }}</span>
            @endif
            <span class="cl-card__title">{{ $p['name'] }}</span>
            {{-- stars sit directly above the price (live card pattern); the row keeps its height when a product has no reviews yet --}}
            @if (! empty($p['rating']))
                <span class="cl-card__rating" role="img" aria-label="Rated {{ number_format($p['rating'], 1) }} out of 5 from {{ number_format($p['reviews'] ?? 0) }} {{ ($p['reviews'] ?? 0) === 1 ? 'review' : 'reviews' }}">
                    @include('demo.partials.feefo-stars', ['rating' => $p['rating'], 'reviews' => $p['reviews'] ?? 0])
                </span>
            @else
                <span class="cl-card__rating cl-card__rating--none" aria-hidden="true"></span>
            @endif
            <span class="cl-card__price">
                <span class="cl-card__now">{{ $p['price_label'] }} <strong>£{{ number_format($p['price'], 2) }}</strong></span>
                @if ($p['was_price'])
                    <span class="cl-card__was">was <s>£{{ number_format($p['was_price'], 2) }}</s></span>
                @endif
            </span>
        </span>
        <span class="cl-card__cta">{{ $oos ? 'Email when available' : 'View details' }}</span>
    </a>
    @include('demo.partials.wish-button', ['sku' => $p['sku'], 'name' => $p['name']])
</article>
