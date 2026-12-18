{{-- Site footer, matched to yougarden.com (17 Dec 2026). Styles: css/yg-live-footer.css. Phones: the columns fold like the live site.
    Every page uses the homepage's style (css/home-footer.css). Pass 'footer_home' => false for the plain one: only /home-old does. --}}
@php
    $footer_home = $footer_home ?? true;
    $yg = 'https://www.yougarden.com';
    $support = 'https://support.yougarden.com/support/home';
    $columns = [
        'Help:' => [['Customer Services', $support], ['Delivery', route('demo.standard-delivery')], ['Track Order', $yg.'/track-order.htm'], ['Lifetime Guarantee', route('demo.lifetime-guarantee')], ['Contact Us', $support], ['Catalogue Request', $yg.'/catalogue-request.htm'], ['Fast Order', $yg.'/fast-order.htm'], ['Join The Team', $yg.'/join.htm'], ['Wholesale Enquiries', $yg.'/wholesale.htm']],
        'Garden advice:' => [['Jobs To Do This Month', $yg.'/blog/category/gardening-calendar/'], ['Plant Care Instructions', $yg.'/blog/category/plant-care-guides/'], ['Plant Finder', $yg.'/plant-finder.htm'], ['Affiliate Programme', $yg.'/affiliate-programme.htm'], ['Videos', $yg.'/videos.htm'], ['Blog', $yg.'/blog/']],
        'Shopping:' => [['eGift Vouchers', $yg.'/item-p-220001/egift-voucher'], ['About Us', route('demo.about-us')], ['Terms & Conditions', $yg.'/terms-and-conditions.htm'], ['Privacy policy', $yg.'/privacy-policy.htm'], ['Cookie policy', $yg.'/cookie-policy.htm'], ['Modern Slavery Policy', $yg.'/modern-slavery-policy.htm'], ['YouGarden Reviews', $yg.'/you-garden-reviews.htm'], ['Discount Codes', $yg.'/discount-codes.htm']],
    ];
    $chevron = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8l8 8 8-8"/></svg>';
@endphp
<link rel="stylesheet" href="{{ asset('css/yg-live-footer.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-live-footer.css') }}">
@if (! empty($footer_home))
<link rel="stylesheet" href="{{ asset('css/home-footer.css') }}?v={{ \App\Support\AssetVersion::of('css/home-footer.css') }}">
@endif
<footer class="yf{{ empty($footer_home) ? '' : ' yf--home' }}" id="site-footer">
    @if (! empty($footer_home))
        <div class="yf__promise">
            <div class="yf__promise-copy">
                <h2>Our double guarantee to you</h2>
                <ol>
                    <li>If you're not totally happy with your order, return it within 30 days and we'll replace or refund in full!</li>
                    <li>Should any hardy plant fail to thrive thereafter, we'll replace free of charge - you just pay the P&amp;P</li>
                </ol>
                <a href="{{ route('demo.lifetime-guarantee') }}">Lifetime guarantee</a>
            </div>
            <img src="{{ asset('images/home-preview/mobile-shop/bulb-clearance-wide.jpg') }}" alt="" width="800" height="600" loading="lazy" decoding="async">
        </div>
    @endif
    <div class="yf__main">
        <div class="yf__cols">
            @foreach ($columns as $title => $links)
                <div class="yf__col">
                    <h2>{{ empty($footer_home) ? $title : rtrim($title, ':') }}<button type="button" aria-expanded="false" aria-controls="yf-{{ $loop->index }}" aria-label="{{ rtrim($title, ':') }}" data-yf-toggle>{!! $chevron !!}</button></h2>
                    <ul id="yf-{{ $loop->index }}">
                        @foreach ($links as [$label, $url])
                            <li><a href="{{ $url }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            @if (empty($footer_home))
            <div class="yf__col yf__col--wide">
                <h2>Double guarantee to you:<button type="button" aria-expanded="false" aria-controls="yf-guarantee" aria-label="Double guarantee to you" data-yf-toggle>{!! $chevron !!}</button></h2>
                <ol id="yf-guarantee">
                    <li>If you're not totally happy with your order, return it within 30 days and we'll replace or refund in full!</li>
                    <li>Should any hardy plant fail to thrive thereafter, we'll replace free of charge - you just pay the P&amp;P</li>
                </ol>
            </div>
            @endif
            <div class="yf__col yf__col--pay">
                <h2>All major payments accepted</h2>
                <ul class="yf__cards">
                    @foreach (['visa' => 'Visa', 'amex' => 'American Express', 'mastercard' => 'Mastercard', 'paypal' => 'PayPal', 'amazon' => 'Amazon Pay', 'apple' => 'Apple Pay'] as $card => $name)
                        <li class="is-{{ $card }}" role="img" aria-label="{{ $name }}"></li>
                    @endforeach
                </ul>
                <a class="yf__amo" href="https://www.amo.co.uk" target="_blank" rel="noopener" aria-label="Powered by AMO"></a>
            </div>
        </div>
        <div class="yf__social">
            <a href="https://www.youtube.com/channel/UCLMujNspgKbXY3oAQ4qUvYg" target="_blank" rel="noopener" aria-label="YouTube"><svg viewBox="0 0 576 512" aria-hidden="true"><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"/></svg></a>
            <a href="https://www.facebook.com/YouGardenUK/" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 448 512" aria-hidden="true"><path d="M448 56.7v398.5c0 13.7-11.1 24.7-24.7 24.7H309.1V306.5h58.2l8.7-67.6h-67v-43.2c0-19.6 5.4-32.9 33.5-32.9h35.8v-60.5c-6.2-.8-27.4-2.7-52.2-2.7-51.6 0-87 31.5-87 89.4v49.9h-58.4v67.6h58.4V480H24.7C11.1 480 0 468.9 0 455.3V56.7C0 43.1 11.1 32 24.7 32h398.5c13.7 0 24.8 11.1 24.8 24.7z"/></svg></a>
            <a href="https://www.instagram.com/yougardenuk/" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 448 512" aria-hidden="true"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg></a>
            <a href="https://www.pinterest.co.uk/yougardenltd/" target="_blank" rel="noopener" aria-label="Pinterest"><svg viewBox="0 0 496 512" aria-hidden="true"><path d="M496 256c0 137-111 248-248 248-25.6 0-50.2-3.9-73.4-11.1 10.1-16.5 25.2-43.5 30.8-65 3-11.6 15.4-59 15.4-59 8.1 15.4 31.7 28.5 56.8 28.5 74.8 0 128.7-68.8 128.7-154.3 0-81.9-66.9-143.2-152.9-143.2-107 0-163.9 71.8-163.9 150.1 0 36.4 19.4 81.7 50.3 96.1 4.7 2.2 7.2 1.2 8.3-3.3.8-3.4 5-20.3 6.9-28.1.6-2.5.3-4.7-1.7-7.1-10.1-12.5-18.3-35.3-18.3-56.6 0-54.7 41.4-107.6 112-107.6 60.9 0 103.6 41.5 103.6 100.9 0 67.1-33.9 113.6-78 113.6-24.3 0-42.6-20.1-36.7-44.8 7-29.5 20.5-61.3 20.5-82.6 0-19-10.2-34.9-31.4-34.9-24.9 0-44.9 25.7-44.9 60.2 0 22 7.4 36.8 7.4 36.8s-24.5 103.8-29 123.2c-5 21.4-3 51.6-.9 71.2C65.4 450.9 0 361.1 0 256 0 119 111 8 248 8s248 111 248 248z"/></svg></a>
        </div>
    </div>
    <div class="yf__legal">
        <p>Registered Company Name: YouGarden. Registered Company Address: Eventus House, Sunderland Road, Market Deeping, Peterborough, PE6 8FD.<br>Registered Company Number: 07864712. Registered in England &amp; Wales.<br>YouGarden is a Shopping @ Home Limited Company.</p>
        <p>Copyright &copy; YouGarden {{ now()->year }}</p>
    </div>
</footer>
<script>
document.querySelectorAll('[data-yf-toggle]').forEach(function (b) {
    b.addEventListener('click', function () { b.setAttribute('aria-expanded', b.getAttribute('aria-expanded') === 'true' ? 'false' : 'true'); });
});
</script>
