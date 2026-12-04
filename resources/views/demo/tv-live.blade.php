@extends('demo.layout')

@section('title', 'YouGarden TV Live | Live garden shows every Thursday & Sunday')

@section('body_class', 'demo-tv-live')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ filemtime(public_path('css/yg-drawer-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/demo-pdp-reviews-footer.css') }}?v={{ filemtime(public_path('css/demo-pdp-reviews-footer.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/demo-listing.css') }}?v={{ filemtime(public_path('css/demo-listing.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/tv-live.css') }}?v={{ filemtime(public_path('css/tv-live.css')) }}">
@endpush

@section('content')
@php
    $isLive = $schedule['is_live'];
    $onAirCount = collect($lineup)->where('on_air', true)->count();
@endphp
<div class="demo-site demo-site--tv-live">
    @include('demo.partials.site-chrome', [
        'cart' => $cart,
        'show_trust' => true,
        'search_placeholder' => 'Search show plants…',
    ])

    <main class="tv" id="tv-live-main">
        <nav class="tv-crumb" aria-label="Breadcrumb">
            <a href="{{ route('demo.home') }}">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">YouGarden TV</span>
        </nav>

        {{-- ---------- studio: player + show info ---------- --}}
        <section class="tv-studio{{ $isLive ? ' is-live' : '' }}" aria-labelledby="tv-title">
            <div class="tv-player" data-tv-player>
                <div class="tv-player__frame" data-tv-frame>
                    <iframe
                        class="tv-player__iframe"
                        id="tv-live-iframe"
                        title="YouGarden TV"
                        src=""
                        data-src="{{ $youtubeEmbed }}"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                        allowfullscreen
                        hidden
                    ></iframe>

                    <button type="button" class="tv-player__cover" data-tv-play aria-label="{{ $isLive ? 'Watch the live show' : 'Play the latest show' }}">
                        <img src="{{ $youtubePoster }}" alt="" width="480" height="360" fetchpriority="high">
                        <span class="tv-player__shade" aria-hidden="true"></span>
                        <span class="tv-player__tag{{ $isLive ? ' is-live' : '' }}">
                            @if ($isLive)
                                <span class="tv-dot" aria-hidden="true"></span> Live now
                            @else
                                Latest show
                            @endif
                        </span>
                        <span class="tv-player__play" aria-hidden="true"></span>
                        <span class="tv-player__label">{{ $isLive ? 'Watch live' : 'Watch the latest show' }}</span>
                    </button>

                    <button type="button" class="tv-player__close" data-tv-unfloat aria-label="Close mini player" hidden>&times;</button>
                </div>
            </div>

            <div class="tv-info">
                <p class="tv-kicker">
                    <span class="tv-kicker__logo" aria-hidden="true">TV</span>
                    YouGarden TV
                </p>
                <h1 class="tv-title" id="tv-title">Live from the Potting Shed</h1>
                <p class="tv-lede">Every <strong>Thursday 2pm</strong> &amp; <strong>Sunday 11am</strong>. Our hosts share expert advice, show-only offers and free gifts for live viewers.</p>

                <div class="tv-next" data-tv-schedule data-countdown-target="{{ $schedule['next_iso'] }}" data-status="{{ $schedule['status'] }}">
                    <p class="tv-next__label">
                        @if ($isLive)
                            <span class="tv-dot" aria-hidden="true"></span> On air now · ends in
                        @else
                            Next show starts in
                        @endif
                    </p>
                    <div class="tv-count" aria-live="off" role="timer" aria-label="{{ $isLive ? 'Time until the show ends' : 'Time until the next show' }}">
                        <span class="tv-count__unit"><strong data-tv-unit="d">0</strong><small>days</small></span>
                        <span class="tv-count__unit"><strong data-tv-unit="h">00</strong><small>hrs</small></span>
                        <span class="tv-count__unit"><strong data-tv-unit="m">00</strong><small>mins</small></span>
                        <span class="tv-count__unit"><strong data-tv-unit="s">00</strong><small>secs</small></span>
                    </div>
                </div>

                <ul class="tv-slots" aria-label="Show schedule">
                    @foreach ($upcoming as $slot)
                        <li class="tv-slot{{ $slot['is_next'] ? ' is-next' : '' }}">
                            <span class="tv-slot__day">{{ $slot['day'] }}</span>
                            <span class="tv-slot__time">{{ $slot['time'] }}</span>
                            <span class="tv-slot__date">
                                @if ($slot['is_live'])
                                    Live now
                                @elseif ($slot['is_next'])
                                    Next · {{ $slot['date'] }}
                                @else
                                    {{ $slot['date'] }}
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>

                <a class="tv-yt" href="{{ $youtubeChannelUrl }}" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                    Watch on YouTube
                </a>
            </div>

            {{-- merchandising: what's on the show, buyable without leaving the player --}}
            @php $onAir = collect($lineup)->where('on_air', true)->values(); @endphp
            @if ($onAir->isNotEmpty())
                <div class="tv-onair" aria-labelledby="tv-onair-title">
                    <div class="tv-onair__head">
                        <h2 class="tv-onair__title" id="tv-onair-title"><span class="tv-dot" aria-hidden="true"></span> Featured on the show</h2>
                        <a class="tv-onair__all" href="#tv-shop">See all {{ count($lineup) }} <span aria-hidden="true">→</span></a>
                    </div>
                    <ul class="tv-onair__list">
                        @foreach ($onAir as $item)
                            <li class="tv-onair__item">
                                <img src="{{ $item['image'] }}" alt="" width="500" height="500" loading="lazy">
                                <span class="tv-onair__meta">
                                    <span class="tv-onair__name">{{ $item['name'] }}</span>
                                    <span class="tv-onair__price">£{{ number_format(! empty($club_member) ? $item['club_price'] : $item['price'], 2) }}@if (! empty($club_member)) <small>Club</small>@endif</span>
                                </span>
                                <button type="button" class="tv-onair__add" data-tv-add data-sku="{{ $item['sku'] }}" data-variant="{{ $item['variant'] }}" aria-label="Add {{ $item['name'] }} to basket">
                                    <span data-tv-add-label>Add</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>

        {{-- ---------- club strip ---------- --}}
        @if (! empty($club_member))
            <p class="tv-club tv-club--member">
                <span class="tv-club__star" aria-hidden="true">★</span>
                <span><strong>Club member prices are showing</strong> — an extra 15% off everything on the show.</span>
            </p>
        @else
            <a class="tv-club" href="{{ route('demo.club') }}">
                <span class="tv-club__star" aria-hidden="true">★</span>
                <span><strong>Club members save an extra 15%</strong> on every show product, plus £20 in vouchers.</span>
                <span class="tv-club__cta">Join from £10 <span aria-hidden="true">→</span></span>
            </a>
        @endif

        {{-- ---------- shop the show ---------- --}}
        <section class="tv-shop" aria-labelledby="tv-shop-title" id="tv-shop">
            <div class="tv-shop__head">
                <div>
                    <h2 class="tv-shop__title" id="tv-shop-title">Shop the show</h2>
                    <p class="tv-shop__count" data-tv-results aria-live="polite">{{ count($lineup) }} products</p>
                </div>
                <label class="tv-search">
                    <span class="visually-hidden">Search the show</span>
                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15zm5.3-2.2L21 21"/></svg>
                    <input type="search" placeholder="Search the show" autocomplete="off" data-tv-search>
                </label>
            </div>

            <div class="tv-chips" role="group" aria-label="Filter the show">
                @foreach ($categories as $cat)
                    <button type="button" class="tv-chip{{ $cat['id'] === 'all' ? ' is-active' : '' }}" data-tv-filter="{{ $cat['id'] }}" aria-pressed="{{ $cat['id'] === 'all' ? 'true' : 'false' }}">
                        @if ($cat['id'] === 'on-air')<span class="tv-dot tv-dot--small" aria-hidden="true"></span>@endif
                        {{ $cat['label'] }}
                        @if ($cat['id'] === 'on-air')<span class="tv-chip__n">{{ $onAirCount }}</span>@endif
                    </button>
                @endforeach
            </div>

            <div class="tv-grid" id="tv-live-grid">
                @foreach ($lineup as $item)
                    @php
                        $qvPayload = \App\Services\DemoCart::quickViewPayload([
                            'sku' => $item['sku'],
                            'name' => $item['name'],
                            'image' => $item['image'],
                            'price' => $item['price'],
                            'club_price' => $item['club_price'],
                            'price_label' => 'Just',
                            'was_price' => null,
                            'variant' => $item['variant'],
                            'url' => route('demo.pdp'),
                            'rating' => 4.6,
                            'reviews' => 120,
                            'discount' => 0,
                            'blurb' => ! empty($item['deal']) ? ('As seen on YouGarden TV · '.$item['deal']) : 'As seen on YouGarden TV.',
                            'description' => $item['name'].' — featured on YouGarden TV. Order while you watch and our hosts will show you how to get the best from it.',
                            'features' => [['label' => $item['category_label']], ['label' => 'As seen on TV']],
                        ]);
                    @endphp
                    <article
                        class="tv-card{{ $item['on_air'] ? ' is-on-air' : '' }}"
                        data-tv-card
                        data-qv-card
                        data-category="{{ $item['category'] }}"
                        data-on-air="{{ $item['on_air'] ? '1' : '0' }}"
                        data-search="{{ strtolower($item['name'].' '.$item['category_label'].' '.($item['deal'] ?? '')) }}"
                        data-qv-json="{{ json_encode($qvPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) }}"
                    >
                        <div class="tv-card__media">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" width="500" height="500" loading="lazy" decoding="async">
                            @if ($item['on_air'])
                                <span class="tv-card__flag tv-card__flag--air"><span class="tv-dot tv-dot--small" aria-hidden="true"></span> On air</span>
                            @elseif ($item['deal'])
                                <span class="tv-card__flag">{{ $item['deal'] }}</span>
                            @endif
                            <button type="button" class="tv-card__qv" data-qv-open aria-haspopup="dialog" aria-controls="listing-quick-view">Quick view</button>
                        </div>
                        <div class="tv-card__body">
                            <p class="tv-card__cat">{{ $item['category_label'] }}</p>
                            <h3 class="tv-card__name">{{ $item['name'] }}</h3>
                            <p class="tv-card__variant">{{ $item['variant'] }}</p>
                            <div class="tv-card__price">
                                @if (! empty($club_member))
                                    <span class="tv-card__now tv-card__now--club">£{{ number_format($item['club_price'], 2) }}</span>
                                    <span class="tv-card__was">£{{ number_format($item['price'], 2) }}</span>
                                    <span class="tv-card__club">Club price</span>
                                @else
                                    <span class="tv-card__now">£{{ number_format($item['price'], 2) }}</span>
                                    <span class="tv-card__club">Club £{{ number_format($item['club_price'], 2) }}</span>
                                @endif
                            </div>
                            <button type="button" class="tv-card__add" data-tv-add data-sku="{{ $item['sku'] }}" data-variant="{{ $item['variant'] }}">
                                <span data-tv-add-label>Add to basket</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="tv-empty" data-tv-empty hidden>
                <p>Nothing on the show matches that.</p>
                <button type="button" class="tv-empty__reset" data-tv-reset>Show everything</button>
            </div>
        </section>

        {{-- ---------- how it works ---------- --}}
        <section class="tv-how" aria-labelledby="tv-how-title">
            <h2 class="tv-how__title" id="tv-how-title">How YouGarden TV works</h2>
            <ol class="tv-how__steps">
                <li><strong>Tune in</strong><span>Watch here or on YouTube every Thursday at 2pm and Sunday at 11am — it's free.</span></li>
                <li><strong>Ask the experts</strong><span>Send your gardening questions in the live chat and our hosts answer them on air.</span></li>
                <li><strong>Shop the show</strong><span>Everything featured is listed above. Add it to your basket while you watch.</span></li>
            </ol>
        </section>
    </main>

    {{-- mobile: quick way back to the show --}}
    <a class="tv-bar{{ $isLive ? ' is-live' : '' }}" href="#tv-title" data-tv-bar hidden>
        @if ($isLive)
            <span class="tv-dot" aria-hidden="true"></span> <strong>Live now</strong> · back to the show
        @else
            <strong>Next show:</strong> {{ $upcoming[0]['day'] ?? '' }} {{ $upcoming[0]['time'] ?? '' }}
        @endif
        <span class="tv-bar__go" aria-hidden="true">▶</span>
    </a>

    @include('demo.partials.site-shell-footer')
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>

@include('demo.partials.listing-quick-view')
@endsection

@push('scripts')
    <script>window.__YG_CART_DRAWER_ENABLED = true;</script>
    <script src="{{ asset('js/tv-live.js') }}?v={{ filemtime(public_path('js/tv-live.js')) }}" defer></script>
    <script src="{{ asset('js/demo-listing-quick-view.js') }}?v={{ filemtime(public_path('js/demo-listing-quick-view.js')) }}" defer></script>
@endpush
