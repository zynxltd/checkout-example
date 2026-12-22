{{-- yougarden.com's help centre in one place. Answers: data/info-content.json --}}
@php($help = \App\Cms\InfoContent::all()['help'])
<div class="cp-quick">
    <a href="{{ route('demo.account.orders') }}"><strong>Track an order</strong><span>See where it is</span></a>
    <a href="{{ route('demo.standard-delivery') }}"><strong>Delivery</strong><span>Costs, times and couriers</span></a>
    <a href="{{ route('demo.lifetime-guarantee') }}"><strong>Our guarantee</strong><span>30 days, then for life</span></a>
    <a href="{{ route('demo.page', 'contact-us') }}"><strong>Contact us</strong><span>Phone, email or message</span></a>
</div>
<div class="cp-help" data-help>
    <label class="cp-help__find"><span>Search for an answer</span><input type="search" placeholder="For example: cancel my order" autocomplete="off" data-help-search></label>
    <p class="cp-help__none" role="status" data-help-none hidden>No answers match that. Try another word, or <a href="{{ route('demo.page', 'contact-us') }}">contact us</a>.</p>
    @foreach ($help as $topic)
        <section data-help-topic>
            <h2>{{ $topic['title'] }}</h2>
            @foreach ($topic['items'] as $item)
                <details id="q-{{ $item['id'] }}">
                    <summary>{{ $item['q'] }}</summary>
                    <div class="cp__body">{!! $item['a'] !!}</div>
                </details>
            @endforeach
        </section>
    @endforeach
</div>
