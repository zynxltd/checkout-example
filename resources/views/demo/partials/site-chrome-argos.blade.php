{{-- Storefront header chrome (header v2 — matches the Crazy Egg header/nav variant) --}}
@php
    use App\Services\DemoAccount;

    $accountLoggedIn = DemoAccount::isLoggedIn();
    $accountClubMember = $accountLoggedIn && DemoAccount::isClubMember();
    $accountFirstName = $accountLoggedIn ? (DemoAccount::user()['first_name'] ?? '') : '';
    $yg = 'https://www.yougarden.com';
@endphp
{{--
    Header v2 — mirrors the Crazy Egg variant (ab-tests/crazyegg-header-nav-v2.*).
    Styles: public/css/yg-header-v2.css · Behaviour: public/js/yg-header-v2.js
    Hooks kept for existing scripts: #demo-mobile-nav-open (mobile menu), [data-search-suggest] + .demo-header__search-* (search
    suggestions), mini-basket partial (#topbar-cart-*, [data-mini-basket*], data-open-drawer), .js-header-cart-count badges.
    Previous header: site-chrome-argos.backup-pre-header-v2.blade.php
--}}
@php
    $yhIcons = [
        'search' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M16.5 16.5L21 21" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>',
        'user' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
        'menu' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>',
        'play' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M10 8.5v5l4.5-2.5z" fill="currentColor"/><path d="M8 21h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
        'star' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.8l2.8 5.8 6.3.9-4.6 4.4 1.1 6.3L12 17.2l-5.6 3 1.1-6.3L2.9 9.5l6.3-.9z" fill="currentColor"/></svg>',
        'chev' => '<svg viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5L6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'arrow' => '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ];
    $yhWheelbarrow = asset('images/icons/icon-wheelbarrow.png').'?v='.\App\Support\AssetVersion::of('images/icons/icon-wheelbarrow.png');
    $yhDoc = \App\Cms\Documents::data('header');
    $yhLogo = asset($yhDoc['logo']);

    // Category bar: same order and labels as the live site; panels come from the shop menu data
    $yhDepts = collect($shop_menu ?? [])->keyBy('title');
    $yhDeptOrder = ['Garden Plants', 'Houseplants', 'Trees & Shrubs', 'Fruits & Veg', 'Outdoor Living'];
    $yhNav = [['label' => 'NEW', 'url' => route('demo.new'), 'flag' => 'new', 'current' => request()->routeIs('demo.new')],
              ['label' => 'Christmas', 'url' => route('demo.christmas'), 'flag' => 'xmas', 'current' => request()->routeIs('demo.christmas')]];
    foreach ($yhDeptOrder as $deptTitle) {
        if (! $yhDepts->has($deptTitle)) continue;
        $dept = $yhDepts->get($deptTitle);
        $cols = [];
        foreach ($dept['children'] ?? [] as $cat) {
            $links = collect($cat['children'] ?? [])
                ->reject(fn ($c) => str_starts_with(strtolower($c['label']), 'view all'))
                ->values()->all();
            $cols[] = ['label' => $cat['label'], 'url' => $cat['url'], 'links' => $links];
        }
        $yhNav[] = ['label' => str_replace('&', 'and', $dept['title']), 'url' => $dept['url'], 'flag' => '', 'cols' => $cols,
                    'id' => \Illuminate\Support\Str::slug($dept['title']), 'image' => $dept['image'] ?? null,
                    'count' => count($cols)];
    }
    $yhNav[] = ['label' => 'Sale', 'url' => route('demo.sale'), 'flag' => 'sale', 'current' => request()->routeIs('demo.sale')];
@endphp
{{-- The photo menu. ?menu=current in the link shows the previous one. Set before the header shows, so it does not jump --}}
<script>
(function (html) {
    html.classList.toggle('nav-photo', ! /[?&]menu=current/.test(location.search));
    // Version 2 is the default. ?menu=v1 shows version 1 and ?menu=v2 goes back; the choice is kept in this browser (App\Support\PhotoMenu::isV2)
    var menu = /[?&]menu=(v[12])\b/.exec(location.search);
    if (menu) document.cookie = '{{ \App\Support\PhotoMenu::COOKIE }}=' + menu[1] + '; path=/; max-age=' + (menu[1] === 'v1' ? 31536000 : 0) + '; samesite=lax';
    // Menu photos load the first time a menu is opened
    var load = function (box) { box.querySelectorAll('img[data-src]').forEach(function (i) { i.src = i.dataset.src; i.removeAttribute('data-src'); }); };
    ['mouseover', 'focusin'].forEach(function (type) {
        document.addEventListener(type, function (e) { var item = e.target.closest && e.target.closest('.pm .yh__item'); if (item) load(item); });
    });
    document.addEventListener('click', function (e) {
        if (! html.classList.contains('nav-photo') || ! e.target.closest('#demo-mobile-nav-open, [data-mobile-nav-trigger], [data-nav-open]')) return;
        var open = e.target.closest('[data-nav-open]'), view = document.querySelector('[data-nav-view="' + (open ? open.dataset.navOpen : 'root') + '"]');
        if (view) load(view);
    });
})(document.documentElement);
</script>
<div class="yh-spacer" aria-hidden="true"></div>
<header class="yh" id="yh" role="banner" data-yh>
    {{-- The promises: CMS, Header. Styles: css/yg-header-float.css --}}
    <div class="yh__promises" aria-label="Store promises">
        @foreach ($yhDoc['promises'] as $promise)
            <p>@if ($promise['image'])<img src="{{ asset($promise['image']) }}" alt="" width="72" height="24">@else<span class="yh__club-star">{!! $yhIcons['star'] !!}</span>@endif{{ $promise['text'] }}</p>
        @endforeach
    </div>
    <div class="yh__main">
        <div class="yh__main-inner">
            <button
                type="button"
                class="yh__burger"
                id="demo-mobile-nav-open"
                aria-label="Menu"
                aria-expanded="false"
                aria-controls="demo-mobile-nav"
            ><span class="yh__ico" aria-hidden="true">{!! $yhIcons['menu'] !!}</span><span class="yh__burger-txt">Menu</span></button>

            <a href="{{ route('demo.home') }}" class="yh__logo" aria-label="YouGarden home">
                <img src="{{ $yhLogo }}" alt="YouGarden — gardening for everyone" width="300" height="96">
            </a>

            <form class="yh__search demo-header__search" role="search" data-search-suggest action="{{ route('demo.search') }}" method="get">
                <input
                    type="search"
                    class="demo-header__search-input"
                    placeholder="{{ $yhDoc['search_placeholder'] }}"
                    name="q"
                    value="{{ request()->routeIs('demo.search') ? request('q') : '' }}"
                    aria-label="Search"
                    autocomplete="off"
                >
                <button type="submit" class="demo-header__search-btn" aria-label="Search"><span class="yh__ico" aria-hidden="true">{!! $yhIcons['search'] !!}</span></button>
                <div class="yg-search-suggest" id="yg-search-suggest" data-search-suggest-panel hidden>
                    <p class="yg-search-suggest__label">Recommended searches</p>
                    <ul class="yg-search-suggest__list" data-search-suggest-list role="listbox" aria-label="Recommended searches"></ul>
                </div>
            </form>

            <div class="yh__utils">
                <a class="yh__util yh__util--tv" href="{{ route('demo.tv-live') }}" aria-label="YouGarden TV, watch live">
                    <span class="yh__ico" aria-hidden="true"><img src="{{ asset('images/icons/icon-yg-tv.png') }}" alt="" width="34" height="34"></span>
                    <span class="yh__util-text"><span class="yh__util-label"><span class="yh__long">YouGarden </span>TV</span></span>
                </a>

                <a
                    class="yh__util yh__util--club"
                    href="{{ $accountClubMember ? route('demo.account.club') : route('demo.club') }}"
                    aria-label="{{ $accountClubMember ? 'Your Club membership' : 'Club discounts, join now' }}"
                >
                    <span class="yh__ico" aria-hidden="true">{!! $yhIcons['star'] !!}</span>
                    <span class="yh__util-text">
                        <span class="yh__util-label">{{ $accountClubMember ? 'Your' : 'Join' }} <span class="yh__line2">{{ $accountClubMember ? 'Club' : 'the Club' }}</span></span>
                    </span>
                </a>

                {{-- Match yg-wishlist.js before first paint so saved items never displace the search and account links. --}}
                @php
                    $savedSkus = request()->cookie(\App\Http\Controllers\WishlistController::COOKIE);
                    $wishCount = is_string($savedSkus)
                        ? count(preg_grep('/^[A-Za-z0-9]+$/D', explode('.', $savedSkus)))
                        : 0;
                @endphp
                <a class="yh__util yh__util--wish" href="{{ route('demo.wishlist') }}" data-wish-link @if (!$wishCount)hidden @endif title="Wishlist">
                    <span class="yh__ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M12 20.3S3.8 15.2 3.8 9.4A4.5 4.5 0 0 1 12 6.8a4.5 4.5 0 0 1 8.2 2.6c0 5.8-8.2 10.9-8.2 10.9z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg><span class="yh__badge" data-wish-count>{{ $wishCount ?: '' }}</span></span>
                    <span class="yh__util-text"><span class="yh__util-label">Wishlist</span></span>
                </a>

                <div class="yh__acc">
                    <a
                        class="yh__util yh__util--acc"
                        href="{{ $accountLoggedIn ? route('demo.account.home') : route('demo.account.login') }}"
                        aria-haspopup="true"
                    >
                        <span class="yh__ico" aria-hidden="true">{!! $yhIcons['user'] !!}</span>
                        <span class="yh__util-text">
                            <span class="yh__util-label"><span class="yh__my">My </span>Account</span>
                        </span>
                    </a>
                    <div class="yh__acc-drop">
                        @if ($accountLoggedIn)
                            <a class="yh__btn" href="{{ route('demo.account.home') }}">My account</a>
                            <a class="yh__acc-link" href="{{ route('demo.account.orders') }}">My orders</a>
                            <a class="yh__acc-link" href="{{ route('demo.wishlist') }}">My wishlist</a>
                            <form method="post" action="{{ route('demo.account.logout') }}">
                                @csrf
                                <button type="submit" class="yh__acc-link">Log out</button>
                            </form>
                        @else
                            <a class="yh__btn" href="{{ route('demo.account.login') }}">Sign in</a>
                            <a class="yh__acc-link" href="{{ route('demo.account.register') }}">Create an account</a>
                            <a class="yh__acc-link" href="{{ route('demo.wishlist') }}">My wishlist</a>
                        @endif
                    </div>
                </div>

                <div class="yh__basket" data-yh-basket-home>
                    @include('demo.partials.mini-basket', ['cart' => $cart])
                </div>
            </div>
        </div>
    </div>

    <nav class="yh__nav" aria-label="Shop categories">
        <div class="yh__nav-inner">
            <a href="{{ route('demo.home') }}" class="yh__nav-logo" aria-label="YouGarden home"><img src="{{ $yhLogo }}" alt="YouGarden" width="110" height="35"></a>
            <ul class="yh__list">
                @foreach ($yhNav as $item)
                    @php $hasPanel = ! empty($item['cols']); @endphp
                    <li class="yh__item{{ $item['flag'] ? ' is-'.$item['flag'] : '' }}{{ $hasPanel ? ' has-panel' : '' }}"@if ($hasPanel) data-yh-item @endif>
                        <a
                            class="yh__top"
                            href="{{ $item['url'] }}"
                            @if (! empty($item['current'])) aria-current="page" @endif
                            @if ($hasPanel) aria-expanded="false" aria-controls="yh-panel-{{ $item['id'] }}" @endif
                        >{{ $item['label'] }}@if ($hasPanel)<span class="yh__ico yh__caret" aria-hidden="true">{!! $yhIcons['chev'] !!}</span>@endif</a>
                        @if ($hasPanel)
                            @php $flat = collect($item['cols'])->every(fn ($c) => empty($c['links'])); @endphp
                            <div class="yh__panel" id="yh-panel-{{ $item['id'] }}" role="region" aria-label="{{ $item['label'] }}">
                                <div class="yh__panel-inner">
                                    <div class="yh__panel-head">
                                        <span class="yh__panel-title">{{ $item['label'] }}</span>
                                        <a class="yh__panel-all" href="{{ $item['url'] }}">Shop all {{ $item['label'] }} <span class="yh__ico" aria-hidden="true">{!! $yhIcons['arrow'] !!}</span></a>
                                    </div>
                                    <div class="yh__panel-body">
                                    <div class="yh__grid{{ $flat ? ' is-flat' : '' }}">
                                        @foreach ($item['cols'] as $col)
                                            <div class="yh__group">
                                                <a class="yh__group-title" href="{{ $col['url'] }}">{{ $col['label'] }}</a>
                                                @if (! empty($col['links']))
                                                    <ul class="yh__group-links">
                                                        @foreach ($col['links'] as $sub)
                                                            <li><a href="{{ $sub['url'] }}">{{ $sub['label'] }}</a></li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    @if (! empty($item['image']))
                                        {{-- photo card: the department at a glance --}}
                                        <a class="yh__promo" href="{{ $item['url'] }}">
                                            <span class="yh__promo-img"><img src="{{ $item['image'] }}" alt="" width="320" height="220" loading="lazy" decoding="async"></span>
                                            <span class="yh__promo-text">
                                                <span class="yh__promo-title">Explore {{ $item['label'] }}</span>
                                                <span class="yh__promo-sub">{{ $item['count'] }} categories &middot; easy to grow, delivered to your door</span>
                                            </span>
                                            <span class="yh__promo-cta">Shop now <span class="yh__ico" aria-hidden="true">{!! $yhIcons['arrow'] !!}</span></span>
                                        </a>
                                    @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
            @include('demo.partials.photo-menu')
            <div class="yh__nav-utils">
                <button type="button" class="yh__nav-btn yh__nav-search" aria-label="Search" aria-expanded="false" data-yh-search-toggle><span class="yh__ico" aria-hidden="true">{!! $yhIcons['search'] !!}</span></button>
                <a class="yh__nav-btn yh__nav-acc" href="{{ $accountLoggedIn ? route('demo.account.home') : route('demo.account.login') }}" aria-label="Your account"><span class="yh__ico" aria-hidden="true">{!! $yhIcons['user'] !!}</span></a>
                {{-- the mini basket ([data-mini-basket]) is moved in here by yg-header-v2.js while the bar is stuck --}}
                <div class="yh__basket yh__basket--sticky" data-yh-basket-sticky></div>
            </div>
        </div>
    </nav>

    <div class="yh__chips" aria-label="Quick categories">
        <div class="yh__chips-track">
            <a class="yh__chip is-xmas" href="{{ route('demo.christmas') }}">Christmas</a>
            <a class="yh__chip is-sale" href="{{ route('demo.sale') }}">Sale</a>
            <a class="yh__chip is-new" href="{{ route('demo.new') }}">NEW</a>
            @foreach ($yhNav as $item)
                @if (! empty($item['cols']))
                    <a class="yh__chip" href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @endif
            @endforeach
        </div>
    </div>

    {{-- kept (hidden) for the homepage promo script --}}
    <div class="demo-header__promo" data-header-promo hidden><a data-header-promo-offer href="{{ route('demo.sale') }}" hidden></a></div>
</header>
<div class="yh-backdrop" aria-hidden="true"></div>

@include('demo.partials.mobile-nav-currys')

@if ($show_trust ?? false)
<div class="usp-wrapper" id="usp-wrapper" aria-label="Store promises">
    <div class="usp-inner-wrapper">
        <div class="usp-carousel" id="usp-carousel">
            <div class="usp-track" id="usp-track">
                {{-- Score and review count: App\Support\FeefoScore --}}
                <div class="usp-box">
                    <div class="usp-text">
                        <img src="{{ asset('images/usp_bar/icon_4_YG.png') }}?v={{ \App\Support\AssetVersion::of('images/usp_bar/icon_4_YG.png') }}" class="usp-icon usp-icon--feefo" height="26" width="78" alt="feefo">
                        Rated {{ \App\Support\FeefoScore::RATING }}/5 From {{ \App\Support\FeefoScore::roundedReviews() }} Reviews
                    </div>
                </div>
                <div class="usp-box">
                    <div class="usp-text">
                        <img src="{{ asset('images/usp_bar/icon_3_YG.png') }}?v={{ \App\Support\AssetVersion::of('images/usp_bar/icon_3_YG.png') }}" class="usp-icon" height="26" width="26" alt="">
                        Double Guarantee On Hardy Plants
                    </div>
                </div>
                <div class="usp-box usp-box--right">
                    <div class="usp-text">
                        <img src="{{ asset('images/usp_bar/icon_1_YG.png') }}?v={{ \App\Support\AssetVersion::of('images/usp_bar/icon_1_YG.png') }}" class="usp-icon" height="26" width="26" alt="">
                        Trusted By Over 800k Gardeners
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="yg-argos-page-overlay" data-nav-page-overlay hidden aria-hidden="true"></div>
