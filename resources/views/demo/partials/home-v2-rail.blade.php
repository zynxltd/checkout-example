{{--
    Homepage product rail: heading + "view all" link, horizontally scrolling cards with prev/next buttons,
    each card links to the product and has a one-tap Add to basket.
    Expects: $id, $title, $sub, $link (label,url), $items (HomeV2 cards), $flag, optional $tone ('sale').
--}}
@php $member = ! empty($club_member); @endphp
<section class="hv-rail{{ ! empty($tone) ? ' hv-rail--'.$tone : '' }}" aria-labelledby="hv-{{ $id }}-title" data-hv-rail>
    <div class="hv-rail__head">
        <div>
            <h2 class="hv-h2" id="hv-{{ $id }}-title">{{ $title }}</h2>
            @if (! empty($sub))<p class="hv-rail__sub">{{ $sub }}</p>@endif
        </div>
        <div class="hv-rail__nav">
            <a class="hv-link" href="{{ $link['url'] }}">{{ $link['label'] }} <span aria-hidden="true">→</span></a>
            <button type="button" class="hv-arrow" data-hv-prev aria-label="Previous products" disabled>
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="M15 5l-7 7 7 7"/></svg>
            </button>
            <button type="button" class="hv-arrow" data-hv-next aria-label="More products">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
    <ul class="hv-rail__track" data-hv-track>
        @foreach ($items as $p)
            <li class="hv-card">
                <a class="hv-card__link" href="{{ $p['href'] }}">
                    <span class="hv-card__media">
                        <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" width="500" height="500" loading="lazy" decoding="async">
                        @if ($p['off'] > 0)
                            <span class="hv-card__off">{{ $p['off'] }}% off</span>
                        @elseif (! empty($flag) && empty($tone))
                            <span class="hv-card__flag">{{ $flag }}</span>
                        @endif
                    </span>
                    <span class="hv-card__name">{{ $p['name'] }}</span>
                </a>
                @if (! empty($p['rating']))
                    <span class="hv-card__rating" role="img" aria-label="Rated {{ number_format($p['rating']['rating'], 1) }} out of 5 from {{ number_format($p['rating']['reviews']) }} reviews">
                        @include('demo.partials.feefo-stars', ['rating' => $p['rating']['rating'], 'reviews' => $p['rating']['reviews']])
                    </span>
                @else
                    <span class="hv-card__rating" aria-hidden="true"></span>
                @endif
                <p class="hv-card__price">
                    @if ($member)
                        <span class="hv-card__from">From</span> <strong class="hv-card__club-now">£{{ number_format($p['club_price'], 2) }}</strong>
                        <span class="hv-card__club">Club price</span>
                    @else
                        <span class="hv-card__from">From</span> <strong>£{{ number_format($p['price'], 2) }}</strong>
                        <span class="hv-card__club">Club £{{ number_format($p['club_price'], 2) }}</span>
                    @endif
                </p>
                <button type="button" class="hv-card__add" data-hv-add data-sku="{{ $p['sku'] }}">
                    <span data-hv-add-label>Add to basket</span>
                </button>
            </li>
        @endforeach
    </ul>
</section>
