{{-- Feefo-style star row for PLP cards (matches VWO .feefo-rating-stars markup) --}}
@php
    $rating = (float) ($rating ?? 0);
    $reviews = (int) ($reviews ?? 0);
@endphp
<div class="feefo-product-stars-widget">
    <div class="summary-rating">
        <div class="feefo-rating-stars" aria-hidden="true">
            @for ($i = 1; $i <= 5; $i++)
                @php $fill = $rating >= $i - 0.25 ? 'full' : ($rating >= $i - 0.75 ? 'half' : 'none'); @endphp
                <svg viewBox="0 0 20 20" width="18" height="18" xmlns="http://www.w3.org/2000/svg" focusable="false">
                    <path fill="{{ $fill === 'full' ? '#f5b301' : '#e8e4df' }}" d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.5L10 14.9l-4.94 2.8.94-5.5-4-3.9 5.53-.8L10 1.5z"/>
                    @if ($fill === 'half')
                        {{-- left half filled --}}
                        <path fill="#f5b301" d="M10 1.5v13.4l-4.94 2.8.94-5.5-4-3.9 5.53-.8L10 1.5z"/>
                    @endif
                </svg>
            @endfor
        </div>
        @if ($reviews > 0)
            <span class="reviews-count">({{ number_format($reviews) }})</span>
        @endif
    </div>
</div>
