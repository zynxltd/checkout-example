@extends('demo.layout')

@section('title', $copy['page_title'])
@section('description', $copy['seo_description'])

@section('body_class', 'demo-tv-live')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-drawer-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-pdp-reviews-footer.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-pdp-reviews-footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-listing.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-listing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tv-live.css') }}?v={{ \App\Support\AssetVersion::of('css/tv-live.css') }}">
@endpush

@section('content')
@php
    $isLive = $schedule['is_live'];
    $watchUrl = $isLive ? \App\Services\TvLiveShow::YOUTUBE_CHANNEL_URL.'/live' : 'https://www.youtube.com/watch?v='.\App\Services\TvLiveShow::YOUTUBE_LATEST_VIDEO_ID;
@endphp
<div class="demo-site demo-site--tv-live">
    @include('demo.partials.site-chrome', [
        'cart' => $cart,
        'show_trust' => true,
        'search_placeholder' => 'Search show plants…',
    ])

    <main class="tv" id="tv-live-main">
        {{-- Laid out as yougarden.com/tv-live: words, a large video, then the show's products five across. Added: countdown, reminders, filters, stars and Club prices --}}
        <section class="tv-studio{{ $isLive ? ' is-live' : '' }}" aria-labelledby="tv-title">
            <div class="tv-intro">
                <img class="tv-logo" src="{{ asset('images/icons/YGTV.png') }}" alt="YouGarden TV">
                <h1 class="tv-title" id="tv-title">{{ $copy['title'] }}</h1>
                <p class="tv-times">{{ $copy['heading'] }}</p>
                <p class="tv-lede">{{ $copy['intro'] }}</p>
            </div>

            <div class="tv-player" data-tv-player>
                <div class="tv-player__frame" data-tv-frame>
                    <iframe
                        class="tv-player__iframe"
                        id="tv-live-iframe"
                        title="YouGarden TV"
                        data-src="{{ $youtubeEmbed }}"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                        allowfullscreen
                        hidden
                    ></iframe>

                    <button type="button" class="tv-player__cover" data-tv-play aria-label="{{ $isLive ? 'Watch the live show' : 'Play the latest show' }}">
                        <img src="{{ $youtubePoster }}" alt="" width="640" height="480" fetchpriority="high">
                        <span class="tv-player__play" aria-hidden="true"></span>
                        <span class="tv-player__label">
                            @if ($isLive)<span class="tv-dot" aria-hidden="true"></span> Live now: watch the show @else Watch the latest show @endif
                        </span>
                    </button>

                    <button type="button" class="tv-player__close" data-tv-unfloat aria-label="Close mini player" hidden>&times;</button>
                </div>
            </div>

            <div class="tv-next" data-tv-schedule data-countdown-target="{{ $schedule['next_iso'] }}" data-status="{{ $schedule['status'] }}">
                <p class="tv-next__label">
                    @if ($isLive)
                        <span>On air now</span> <strong>The show ends in</strong>
                    @else
                        <span>Next live show</span> <strong>{{ $upcoming[0]['day'] }} {{ $upcoming[0]['date'] }}, {{ $upcoming[0]['time'] }}</strong>
                    @endif
                </p>
                <div class="tv-count" aria-live="off" role="timer" aria-label="{{ $isLive ? 'Time until the show ends' : 'Time until the next show' }}">
                    <span class="tv-count__unit"><strong data-tv-unit="d">0</strong><small>days</small></span>
                    <span class="tv-count__unit"><strong data-tv-unit="h">00</strong><small>hours</small></span>
                    <span class="tv-count__unit"><strong data-tv-unit="m">00</strong><small>mins</small></span>
                    <span class="tv-count__unit"><strong data-tv-unit="s">00</strong><small>secs</small></span>
                </div>
                <div class="tv-actions">
                    <a class="tv-btn" href="#tv-shop">Shop the show</a>
                    @if ($isLive)
                        <a class="tv-btn tv-btn--line" target="_blank" rel="noopener" href="{{ $watchUrl }}">Join the live chat</a>
                    @else
                        <button type="button" class="tv-btn tv-btn--line" data-tv-calendar="{{ $upcoming[0]['iso'] }}" data-duration="{{ \App\Services\TvLiveShow::SHOW_DURATION_MINUTES }}">Add to calendar</button>
                    @endif
                </div>
            </div>
        </section>

        <div class="tv-in">
        <dialog class="tv-preview" aria-labelledby="tv-preview-title">
            <form method="dialog"><button aria-label="Close product preview">×</button></form>
            <div data-tv-detail></div>
        </dialog>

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
                <select class="tv-sort" aria-label="Sort show products" data-tv-sort>
                    <option value="show">Show order</option>
                    <option value="low">Price low to high</option>
                    <option value="high">Price high to low</option>
                    <option value="name">Name A–Z</option>
                </select>
                <label class="tv-search">
                    <span class="visually-hidden">Search the show</span>
                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15zm5.3-2.2L21 21"/></svg>
                    <input type="search" placeholder="Search by name or item code" autocomplete="off" data-tv-search>
                </label>
            </div>

            <div class="tv-chips" role="group" aria-label="Filter the show">
                @foreach ($categories as $cat)
                    <button type="button" class="tv-chip{{ $cat['id'] === 'all' ? ' is-active' : '' }}" data-tv-filter="{{ $cat['id'] }}" aria-pressed="{{ $cat['id'] === 'all' ? 'true' : 'false' }}">{{ $cat['label'] }}</button>
                @endforeach
            </div>

            <div class="tv-grid" id="tv-live-grid">
                @foreach ($lineup as $item)
                    @php
                        $price = $club_member ? $item['club_price'] : $item['price'];
                        $was = $item['was_price'] ?: $item['show_was'];
                    @endphp
                    <article
                        class="tv-card"
                        data-tv-card
                        data-code="{{ $item['sku'] }}"
                        data-price="{{ $price }}"
                        data-name="{{ $item['name'] }}"
                        data-category="{{ $item['category'] }}"
                        data-search="{{ strtolower($item['sku'].' '.$item['name'].' '.$item['category_label']) }}"
                    >
                        <div class="tv-card__media">
                            <img src="{{ $item['image'] }}" alt="" width="500" height="500" loading="lazy" decoding="async">
                            @if ($item['badge'])<span class="tv-card__flag{{ $item['badge'] === 'New' ? ' tv-card__flag--new' : '' }}">{{ $item['badge'] }}</span>@endif
                            <button type="button" class="tv-card__qv" data-tv-preview="{{ $item['sku'] }}" aria-label="Quick view {{ $item['name'] }}">Quick view</button>
                        </div>
                        <div class="tv-card__body">
                            <h3 class="tv-card__name">@if ($item['url'])<a href="{{ $item['url'] }}">{{ $item['name'] }}</a>@else{{ $item['name'] }}@endif</h3>
                            <div class="tv-card__stars">@if ($item['reviews'])@include('demo.partials.feefo-stars', ['rating' => $item['rating'], 'reviews' => $item['reviews']])@endif</div>
                            <p class="tv-card__variant">{{ $item['variant'] }}</p>
                            <p class="tv-card__price">
                                <strong>£{{ number_format($price, 2) }}</strong>
                                @if ($club_member)<s>£{{ number_format($item['price'], 2) }}</s>@elseif ($was > $price)<s>RRP £{{ number_format($was, 2) }}</s>@endif
                            </p>
                            <p class="tv-card__club">{{ $club_member ? 'Your Club price' : 'Club £'.number_format($item['club_price'], 2) }}</p>
                            @if ($item['available'])
                                <button type="button" class="tv-card__add" data-tv-add data-sku="{{ $item['sku'] }}" data-variant="{{ $item['variant'] }}" aria-label="Add {{ $item['name'] }} to basket"><span data-tv-add-label>Add to basket</span></button>
                            @else
                                <span class="tv-sold">Out of stock</span>
                            @endif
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
                <li><strong>Tune in</strong><span>Watch here or on YouTube every Thursday at 2pm and Sunday at 11am. It's free.</span></li>
                <li><strong>Ask the experts</strong><span>Send your gardening questions in the live chat and our hosts answer them on air.</span></li>
                <li><strong>Shop the show</strong><span>Everything on the show is listed above. Add it to your basket while you watch.</span></li>
            </ol>
            @if ($copy['perks'])
                <ul class="tv-perks">
                    @foreach ($copy['perks'] as $perk)
                        <li>{{ $perk }}</li>
                    @endforeach
                </ul>
            @endif
        </section>
        </div>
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

@endsection

@push('scripts')
    <script>window.__YG_CART_DRAWER_ENABLED = true;</script>
    <script src="{{ asset('js/tv-live.js') }}?v={{ \App\Support\AssetVersion::of('js/tv-live.js') }}" defer></script>
@endpush
