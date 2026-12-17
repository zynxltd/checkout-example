@php
    $showBreakdown = !empty($cart['show_breakdown']);
    $slotClass = $slotClass ?? '';
    $rowClass = $rowClass ?? '';
    $orderTotal = number_format($cart['total'], 2);
@endphp
@if($showBreakdown)
<details class="yg-subtotal-breakdown {{ $slotClass }}">
    <summary class="yg-totals__row yg-totals__row--total yg-subtotal-breakdown__summary">
        <span class="yg-subtotal-breakdown__label">
            {{ $totalRowLabel }}
            <span class="yg-subtotal-breakdown__chev" aria-hidden="true">▾</span>
        </span>
        <span class="yg-subtotal-breakdown__amount">£{{ $orderTotal }}</span>
    </summary>
    <div class="yg-subtotal-breakdown__panel">
        <div class="yg-totals__row"><span>Subtotal</span><span>£{{ number_format($cart['subtotal'], 2) }}</span></div>
        @if(($cart['offer_discount'] ?? 0) > 0)
        <div class="yg-totals__row yg-totals__row--promo"><span>Offer discount</span><span>−£{{ number_format($cart['offer_discount'], 2) }}</span></div>
        @endif
        @if(($cart['voucher_discount'] ?? 0) > 0)
        <div class="yg-totals__row yg-totals__row--promo"><span>Voucher discount</span><span>−£{{ number_format($cart['voucher_discount'], 2) }}</span></div>
        @endif
        <div class="yg-totals__row"><span>Delivery</span><span>£{{ number_format($cart['delivery'], 2) }}</span></div>
        @if(($cart['total_savings'] ?? $cart['your_savings'] ?? 0) > 0)
        <div class="yg-totals__row yg-totals__row--save"><span>Total Saving</span><span>£{{ number_format($cart['total_savings'] ?? $cart['your_savings'] ?? 0, 2) }}</span></div>
        @endif
        {{-- Shown when open (summary is hidden); clicking collapses via the real <summary> --}}
        <button type="button" class="yg-totals__row yg-subtotal-breakdown__order" data-breakdown-collapse>
            <span class="yg-subtotal-breakdown__label">
                {{ $totalRowLabel }}
                <span class="yg-subtotal-breakdown__chev" aria-hidden="true">▾</span>
            </span>
            <span class="yg-subtotal-breakdown__amount">£{{ $orderTotal }}</span>
        </button>
    </div>
</details>
@else
<div class="yg-totals__row yg-totals__row--total {{ $rowClass }}"><span>{{ $totalRowLabel }}</span><span>£{{ $orderTotal }}</span></div>
@endif
