{{-- Feefo's own star row, as on yougarden.com's category pages: part-filled stars and the review count. Styles: .ms-stars in css/home-mobile-shop.css --}}
@php
    // Five 19px stars with 3px gaps (107px): how far across the gold goes
    $full = (int) floor($rating);
    $gold = $full >= 5 ? 100 : ($full * 22 + ($rating - $full) * 19) / 107 * 100;
@endphp
<span class="ms-stars__row" role="img" aria-label="{{ $rating }} out of 5 on Feefo, {{ number_format($reviews) }} {{ $reviews === 1 ? 'review' : 'reviews' }}">
    @foreach (['empty' => 0, 'gold' => round(100 - $gold, 2)] as $layer => $cut)
        <svg class="ms-stars__{{ $layer }}" viewBox="0 0 107 19" width="107" height="19" aria-hidden="true"@if ($cut) style="clip-path: inset(0 {{ $cut }}% 0 0)"@endif>@for ($i = 0; $i < 5; $i++)<use href="#ms-star" x="{{ $i * 22 }}" width="19" height="19"/>@endfor</svg>
    @endforeach
</span>
@if (empty($hideCount))<span class="ms-stars__count" aria-hidden="true">({{ $reviews }})</span>@endif
