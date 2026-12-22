{{-- Home page product card, as on yougarden.com's category pages. $p: App\Support\HomeMobileShop::product(). data-sku feeds Recently viewed --}}
<article class="ms-card" data-sku="{{ $p['sku'] }}">
    <a class="ms-card__photo" href="{{ $p['url'] }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $p['image'] }}" alt="" width="500" height="500" loading="lazy">
        @if ($p['sold_out'])
            <span class="ms-card__off ms-card__off--out">Out of<br>stock</span>
        @elseif ($p['card']['off'])
            <span class="ms-card__off"><span>{{ $p['card']['off'] }}<small>%</small></span>OFF</span>
        @endif
    </a>
    <h3 class="ms-card__name"><a href="{{ $p['url'] }}">{{ $p['name'] }}</a></h3>
    <div class="ms-stars">@if ($p['card']['reviews'])@include('demo.partials.feefo-stars-live', ['rating' => $p['card']['rating'], 'reviews' => $p['card']['reviews']])@endif</div>
    <p class="ms-card__price">{{ $p['card']['label'] }} <strong>{{ '£'.number_format($p['card']['price'], 2) }}</strong><s class="ms-card__was">@if ($p['card']['was'])RRP {{ '£'.number_format($p['card']['was'], 2) }}@endif</s></p>
    <a class="ms-card__view" href="{{ $p['url'] }}" aria-label="View details: {{ $p['name'] }}">View details</a>
    @include('demo.partials.wish-button', ['sku' => $p['sku'], 'name' => $p['name']])
</article>
