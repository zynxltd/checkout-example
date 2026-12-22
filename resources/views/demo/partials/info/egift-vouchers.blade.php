<div class="cp-vouchers">
    @foreach (\App\Services\DemoCart::giftVouchers() as $voucher)
        <div class="cp-voucher">
            <p class="cp-voucher__card"><small>eGift voucher</small><strong>£{{ (int) $voucher['price'] }}</strong><img src="{{ asset('images/yougarden-logo.png') }}" alt="" width="90" height="30" loading="lazy"></p>
            <button class="cp-btn" type="button" data-cp-add="{{ $voucher['sku'] }}" aria-label="Add £{{ (int) $voucher['price'] }} eGift voucher to basket">Add to basket</button>
        </div>
    @endforeach
</div>
