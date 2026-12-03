{{--
    Campaign landing (/new, /christmas, /sale) — live YouGarden category pattern, enhanced:
    compact campaign hero → "shop by" roundels (filters) → toolbar (count, in-stock, sort) → product grid → SEO copy.
    Data: App\Support\CampaignLanding · Styles: public/css/campaign-landing.css · Behaviour: public/js/campaign-landing.js
--}}
@php
    $l = $landing;
    $key = $l['key'];
    $hero = $l['hero'];
    $products = $l['products'];
    $count = count($products);
    $img = fn (string $src) => str_starts_with($src, 'http') ? $src : asset($src);
@endphp
<div class="cl cl--{{ $key }}" data-cl>
    <nav class="cl-crumb" aria-label="Breadcrumb">
        @foreach ($l['crumbs'] ?? [['label' => 'Home', 'url' => route('demo.home')]] as $c)
            <a href="{{ $c['url'] }}">{{ $c['label'] }}</a>
            <span aria-hidden="true">/</span>
        @endforeach
        <span aria-current="page">{{ $l['crumb'] }}</span>
    </nav>

    {{-- ---------- hero ---------- --}}
    <section class="cl-hero" aria-labelledby="cl-title">
        <div class="cl-hero__copy">
            <p class="cl-hero__kicker">{{ $hero['kicker'] }}</p>
            <h1 class="cl-hero__title" id="cl-title">{{ $hero['title'] }}</h1>
            <p class="cl-hero__lede">{{ $hero['lede'] }}</p>
            <div class="cl-hero__actions">
                <a class="cl-btn cl-btn--light" href="#cl-grid">{{ $hero['cta'] }}</a>
                @if (! empty($hero['deadline']))
                    <span class="cl-countdown" data-cl-deadline="{{ $hero['deadline'] }}" data-cl-deadline-label="{{ $hero['deadline_label'] ?? 'delivery' }}" hidden></span>
                @endif
            </div>
            <ul class="cl-hero__points">
                @foreach ($hero['points'] as $point)
                    <li>{{ $point }}</li>
                @endforeach
            </ul>
        </div>
        <div class="cl-hero__media" aria-hidden="true">
            @foreach (array_slice($hero['mosaic'], 0, 3) as $i => $src)
                <div class="cl-hero__tile cl-hero__tile--{{ $i + 1 }}">
                    <img src="{{ $img($src) }}" alt="" width="500" height="500" @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                </div>
            @endforeach
        </div>
    </section>

    {{-- ---------- shop by (filters) ---------- --}}
    <section class="cl-cats" aria-label="{{ $l['cats_label'] }}">
        <h2 class="cl-cats__title">{{ $l['cats_label'] }}</h2>
        <div class="cl-cats__track" role="group" aria-label="{{ $l['cats_label'] }}">
            @foreach ($l['cats'] as $cat)
                <button type="button" class="cl-cat{{ $loop->first ? ' is-on' : '' }}" data-cl-filter="{{ $cat['filter'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                    <span class="cl-cat__img"><img src="{{ $img($cat['image']) }}" alt="" width="120" height="120" loading="lazy" decoding="async"></span>
                    <span class="cl-cat__label">{{ $cat['label'] }}</span>
                </button>
            @endforeach
        </div>
    </section>

    {{-- ---------- grid ---------- --}}
    <section class="cl-results" id="cl-grid" aria-labelledby="cl-grid-title">
        @if (! empty($l['refine']))
            <div class="cl-refine" role="group" aria-label="Refine results">
                <span class="cl-refine__label">Refine</span>
                @foreach ($l['refine'] as $r)
                    <label class="cl-refine__field">
                        <span class="visually-hidden">{{ $r['label'] }}</span>
                        <select data-cl-refine="{{ $r['id'] }}">
                            <option value="">{{ $r['label'] }}: Any</option>
                            @foreach ($r['options'] as $v => $t)
                                <option value="{{ $v }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </label>
                @endforeach
                <button type="button" class="cl-refine__clear" data-cl-reset hidden>Clear all</button>
            </div>
        @endif

        <div class="cl-toolbar">
            <div class="cl-toolbar__lead">
                <h2 class="cl-toolbar__title" id="cl-grid-title" data-cl-heading data-default="{{ $l['grid_title'] }}">{{ $l['grid_title'] }}</h2>
                <p class="cl-toolbar__count" aria-live="polite"><span data-cl-count>{{ $count }}</span> <span data-cl-noun>products</span></p>
            </div>
            <div class="cl-toolbar__controls">
                <label class="cl-switch">
                    <input type="checkbox" data-cl-instock>
                    <span class="cl-switch__ui" aria-hidden="true"></span>
                    <span>In stock only</span>
                </label>
                <label class="cl-sort">
                    <span class="cl-sort__label">Sort by</span>
                    <select data-cl-sort>
                        @foreach ($l['sort'] as $opt)
                            <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </div>

        <div class="cl-grid" data-cl-grid>
            @foreach ($products as $p)
                @php
                    $oos = $p['out_of_stock'];
                    $qv = \App\Services\DemoCart::quickViewPayload(array_merge($p, ['oos' => $oos]));
                    $external = str_starts_with($p['url'], 'http');
                @endphp
                <article
                    class="cl-card{{ $oos ? ' is-oos' : '' }}"
                    data-cl-card
                    data-qv-card
                    data-tags="{{ implode(' ', $p['tags']) }}"
                    data-price="{{ $p['price'] }}"
                    data-discount="{{ $p['discount'] }}"
                    data-rating="{{ $p['rating'] ?? 0 }}"
                    data-order="{{ $p['order'] }}"
                    data-name="{{ strtolower($p['name']) }}"
                    @foreach (($p['attrs'] ?? []) as $ak => $av) data-attr-{{ $ak }}="{{ implode(' ', (array) $av) }}" @endforeach
                    data-oos="{{ $oos ? '1' : '0' }}"
                    data-qv-json="{{ json_encode($qv, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) }}"
                >
                    <a class="cl-card__link" href="{{ $p['url'] }}" @if ($external) target="_blank" rel="noopener" @endif>
                        <span class="cl-card__media">
                            <img src="{{ $img($p['image']) }}" alt="{{ $p['name'] }}" width="500" height="500" loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}" decoding="async">
                            @if (! empty($p['flag']))
                                <span class="cl-flag cl-flag--{{ $p['flag']['tone'] }}">{{ $p['flag']['label'] }}</span>
                            @endif
                            @if ($oos)
                                <span class="cl-roundel cl-roundel--oos">Out of<br>stock</span>
                            @elseif ($p['discount'] > 0)
                                <span class="cl-roundel"><strong>{{ $p['discount'] }}%</strong>off</span>
                            @endif
                        </span>
                        <span class="cl-card__body">
                            @if (! empty($p['meta']))
                                <span class="cl-card__meta">{{ $p['meta'] }}</span>
                            @endif
                            <span class="cl-card__title">{{ $p['name'] }}</span>
                            @if (! empty($p['rating']))
                                <span class="cl-card__rating" aria-label="{{ number_format($p['rating'], 1) }} out of 5 stars, {{ number_format($p['reviews'] ?? 0) }} reviews">
                                    @include('demo.partials.feefo-stars', ['rating' => $p['rating'], 'reviews' => $p['reviews'] ?? 0])
                                </span>
                            @endif
                            <span class="cl-card__price">
                                <span class="cl-card__now">{{ $p['price_label'] }} <strong>£{{ number_format($p['price'], 2) }}</strong></span>
                                @if ($p['was_price'])
                                    <span class="cl-card__was">was <s>£{{ number_format($p['was_price'], 2) }}</s></span>
                                @endif
                            </span>
                            @if ($p['save'] > 0 && ! $oos)
                                <span class="cl-card__save">Save £{{ number_format($p['save'], 2) }}</span>
                            @endif
                        </span>
                        <span class="cl-card__cta">{{ $oos ? 'Email when available' : 'View details' }}</span>
                    </a>
                    <button type="button" class="cl-card__qv" data-qv-open aria-haspopup="dialog" aria-controls="listing-quick-view" aria-label="Quick view: {{ $p['name'] }}">Quick view</button>
                </article>
            @endforeach
        </div>

        <div class="cl-empty" data-cl-empty hidden>
            <p>Nothing matches those filters right now.</p>
            <button type="button" class="cl-btn cl-btn--outline" data-cl-reset>Show everything</button>
        </div>
    </section>

    {{-- ---------- SEO copy (live pattern: title + description + Read more) ---------- --}}
    <section class="cl-seo" aria-labelledby="cl-seo-title">
        <h2 class="cl-seo__title" id="cl-seo-title">{{ $l['seo']['title'] }}</h2>
        <div class="cl-seo__body" id="cl-seo-body" data-collapsed="true">
            @foreach ($l['seo']['body'] as $para)
                <p>{{ $para }}</p>
            @endforeach
        </div>
        <button type="button" class="cl-seo__toggle" data-cl-more aria-expanded="false" aria-controls="cl-seo-body">Read more</button>
    </section>
</div>
