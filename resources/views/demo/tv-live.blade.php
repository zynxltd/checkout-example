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
    $picks = collect($lineup)->where('on_air', true);
    $onAirCount = $picks->count();
    $watchUrl = $isLive ? \App\Services\TvLiveShow::YOUTUBE_CHANNEL_URL.'/live' : 'https://www.youtube.com/watch?v='.\App\Services\TvLiveShow::YOUTUBE_LATEST_VIDEO_ID;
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
                                Show replay
                            @endif
                        </span>
                        <span class="tv-player__play" aria-hidden="true"></span>
                        <span class="tv-player__label">{{ $isLive ? 'Watch live' : 'Watch the replay' }}</span>
                    </button>

                    <button type="button" class="tv-player__close" data-tv-unfloat aria-label="Close mini player" hidden>&times;</button>
                </div>
            </div>

            <div class="tv-info">
                <p class="tv-kicker">
                    <span class="tv-kicker__logo" aria-hidden="true">TV</span>
                    YouGarden TV
                </p>
                <h1 class="tv-title" id="tv-title">{{ $copy['title'] }}</h1>
                <p class="tv-lede">{{ $copy['heading'] }}</p>
                <div class="tv-actions">
                    <a class="tv-shop-link" href="#tv-shop">Shop the show <span aria-hidden="true">↓</span></a>
                    <a class="tv-external" target="_blank" rel="noopener" href="{{ $watchUrl }}">{{ $isLive ? 'Join live chat' : 'Watch on YouTube' }} ↗</a>
                </div>
                <div class="tv-next" data-tv-schedule data-countdown-target="{{ $schedule['next_iso'] }}" data-status="{{ $schedule['status'] }}">
                    <p class="tv-next__label">
                        @if ($isLive)
                            <span class="tv-dot" aria-hidden="true"></span> On air now · ends in
                        @else
                            Next show · {{ $upcoming[0]['day'] }} {{ $upcoming[0]['date'] }} at {{ $upcoming[0]['time'] }} UK
                        @endif
                    </p>
                    <div class="tv-count" aria-live="off" role="timer" aria-label="{{ $isLive ? 'Time until the show ends' : 'Time until the next show' }}">
                        <span class="tv-count__unit"><strong data-tv-unit="d">0</strong><small>days</small></span>
                        <span class="tv-count__unit"><strong data-tv-unit="h">00</strong><small>hrs</small></span>
                        <span class="tv-count__unit"><strong data-tv-unit="m">00</strong><small>mins</small></span>
                        <span class="tv-count__unit"><strong data-tv-unit="s">00</strong><small>secs</small></span>
                    </div>
                </div>

                <details class="tv-schedule">
                    <summary>Show times &amp; calendar reminders</summary>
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
                            @unless ($slot['is_live'])
                                <button type="button" data-tv-calendar="{{ $slot['iso'] }}" data-duration="{{ \App\Services\TvLiveShow::SHOW_DURATION_MINUTES }}" aria-label="Add {{ $slot['day'] }} {{ $slot['date'] }} to calendar">+ Calendar</button>
                            @endunless
                        </li>
                    @endforeach
                    </ul>
                    <small>UK times. Download an .ics file to add a reminder.</small>
                </details>

            </div>

        </section>

        @if ($onAirCount)
            <section class="tv-picks" aria-labelledby="pick-title">
                <div class="tv-picks__head">
                    <h2 id="pick-title">Presenter picks</h2>
                    <div>
                        <button type="button" data-tv-step="-1" aria-label="Previous picks">←</button>
                        <button type="button" data-tv-step="1" aria-label="Next picks">→</button>
                    </div>
                </div>
                <div class="tv-rail" tabindex="0" aria-label="Featured products">
                    @foreach ($picks as $pick)
                        <button type="button" class="tv-pick" data-tv-preview="{{ $pick['sku'] }}">
                            <img src="{{ $pick['image'] }}" width="92" height="92" alt="">
                            <span>{{ $pick['name'] }}<strong>{{ $club_member ? 'Club ' : '' }}£{{ number_format($club_member ? $pick['club_price'] : $pick['price'], 2) }}</strong></span>
                            <span aria-hidden="true">→</span>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif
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
                    <button type="button" class="tv-chip{{ $cat['id'] === 'all' ? ' is-active' : '' }}" data-tv-filter="{{ $cat['id'] }}" aria-pressed="{{ $cat['id'] === 'all' ? 'true' : 'false' }}">
                        @if ($isLive && $cat['id'] === 'on-air')<span class="tv-dot tv-dot--small" aria-hidden="true"></span>@endif
                        {{ $cat['id'] === 'on-air' ? 'Presenter picks' : $cat['label'] }}
                        @if ($cat['id'] === 'on-air')<span class="tv-chip__n">{{ $onAirCount }}</span>@endif
                    </button>
                @endforeach
            </div>

            <div class="tv-grid" id="tv-live-grid">
                @foreach ($lineup as $item)
                    <article
                        class="tv-card{{ $isLive && $item['on_air'] ? ' is-on-air' : '' }}"
                        data-tv-card
                        data-code="{{ $item['sku'] }}"
                        data-price="{{ $club_member ? $item['club_price'] : $item['price'] }}"
                        data-name="{{ $item['name'] }}"
                        data-category="{{ $item['category'] }}"
                        data-on-air="{{ $item['on_air'] ? '1' : '0' }}"
                        data-search="{{ strtolower($item['sku'].' '.$item['name'].' '.$item['category_label'].' '.($item['deal'] ?? '')) }}"
                    >
                        <div class="tv-card__media">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" width="500" height="500" loading="lazy" decoding="async">
                            <button type="button" class="tv-card__qv" data-tv-preview="{{ $item['sku'] }}" aria-label="Quick view {{ $item['name'] }}">Quick view</button>
                            @if ($item['on_air'] && $isLive)
                                <span class="tv-card__flag tv-card__flag--air"><span class="tv-dot tv-dot--small" aria-hidden="true"></span> On air</span>
                            @elseif ($item['on_air'] && (!$item['deal'] || $item['deal'] === 'On air'))
                                <span class="tv-card__flag">Featured</span>
                            @elseif ($item['deal'])
                                <span class="tv-card__flag">{{ $item['deal'] }}</span>
                            @endif
                        </div>
                        <div class="tv-card__body">
                            <p class="tv-card__cat">{{ $item['category_label'] }}</p>
                            <h3 class="tv-card__name">@if ($item['url'])<a href="{{ $item['url'] }}">{{ $item['name'] }}</a>@else{{ $item['name'] }}@endif</h3>
                            <p class="tv-card__variant">{{ $item['variant'] }} · {{ $item['sku'] }}</p>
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
                            @if ($item['available'])
                            <button type="button" class="tv-card__add" data-tv-add data-sku="{{ $item['sku'] }}" data-variant="{{ $item['variant'] }}">
                                <span data-tv-add-label>Add to basket</span>
                            </button>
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
            <p class="tv-about">{{ $copy['intro'] }}</p>
                @if ($copy['perks'])
                    <ul class="tv-perks">
                        @foreach ($copy['perks'] as $perk)
                            <li>{{ $perk }}</li>
                        @endforeach
                    </ul>
                @endif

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

@endsection

@push('scripts')
    <script>window.__YG_CART_DRAWER_ENABLED = true;</script>
    <script src="{{ asset('js/tv-live.js') }}?v={{ \App\Support\AssetVersion::of('js/tv-live.js') }}" defer></script>
@endpush
