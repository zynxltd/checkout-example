{{-- Opens from the purple Club price on product pages, as on yougarden.com. Script: js/yg-live-pdp.js --}}
@php
    $clubIn = ! empty($cart['club_in_cart']);
    $clubFee = \App\Services\DemoCart::CLUB_PRICE;
    $clubBenefits = [
        ['benefit-plants', '15% off', 'plants and accessories'], ['benefit-machinery', '7.5% off', 'outdoor living and machinery'],
        ['benefit-vouchers', '£20 in vouchers', '(4 x £5), plus 2 free delivery vouchers worth £6.99 each'], ['benefit-offers', 'Exclusive offers', 'and expert gardening advice by email'],
    ];
@endphp
<dialog class="club-pop" id="club-popup" aria-labelledby="club-popup-title" data-club-pop>
    <button type="button" class="club-pop__close" data-club-pop-close aria-label="Close"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg></button>
    <div class="club-pop__top">
        <img src="{{ asset('images/club/discount-club-logo.png') }}" alt="YouGarden Discount Club" width="1360" height="1012" loading="lazy">
        <div>
            <h2 id="club-popup-title">Join today and start saving</h2>
            <p>Pay <strong data-club-pop-price></strong> instead of <span data-club-pop-was></span> for this item.</p>
        </div>
    </div>
    <ul>
        @foreach ($clubBenefits as [$icon, $lead, $rest])
            <li><img src="{{ asset('images/club/'.$icon.'.png') }}" alt="" width="44" height="44" loading="lazy"><span><strong>{{ $lead }}</strong> {{ $rest }}</span></li>
        @endforeach
    </ul>
    <div class="club-pop__foot">
        <p class="club-pop__fee"><strong>Just £{{ number_format($clubFee) }}</strong> a year <s>Was £{{ number_format(\App\Services\DemoCart::CLUB_WAS_PRICE) }}</s></p>
        <button type="button" class="club-pop__join" data-club-pop-join data-club-sku="{{ \App\Services\DemoCart::CLUB_SKU_AUTO }}" @if ($clubIn) hidden @endif>Add membership to basket</button>
        <p class="club-pop__in" data-club-pop-in role="status" @if (! $clubIn) hidden @endif>Club membership is in your basket. Your Club prices are on.</p>
        <p class="club-pop__note">Yearly subscription, renewed automatically. <a href="{{ route('demo.club') }}">More about the Club</a></p>
    </div>
</dialog>
