{{-- Sale, Shop by price and New. Included by home-mobile-shop, above or below the product carousels --}}
{{-- Three across on desktop, in this order; on tablets Sale and New share a row with price below. The New links open /new already filtered by type --}}
<div class="ms-strips">
    <section class="ms-strip" aria-labelledby="ms-sale-title">
        <h2 id="ms-sale-title">Sale<span class="ms-strip__comma">,</span> <span class="ms-strip__sub">from 49p</span></h2>
        <a class="ms-strip__all" href="{{ route('demo.sale') }}"><span>Shop all sale</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
    </section>
    <section class="ms-strip ms-strip--price" aria-labelledby="ms-price-title">
        <h2 id="ms-price-title">Shop by price</h2>
        @foreach ([5, 10, 20] as $max)
            <a href="{{ route('demo.sale', ['max' => $max]) }}"><span>Under </span>£{{ $max }}</a>
        @endforeach
    </section>
    <section class="ms-strip ms-strip--new" aria-labelledby="ms-new-title">
        <h2 id="ms-new-title">New in <span class="ms-strip__sub ms-strip__sub--phone">just landed</span></h2>
        <a class="ms-strip__all" href="{{ route('demo.new') }}"><span>Shop all new</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
    </section>
</div>
