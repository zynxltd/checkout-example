{{-- Currys-style mobile nav: root category list + drill-down sub-panels --}}
<div class="demo-mobile-nav demo-mobile-nav--currys" id="demo-mobile-nav" hidden>
    <div class="demo-mobile-nav__overlay" id="demo-mobile-nav-overlay" tabindex="-1" aria-hidden="true"></div>
    <aside
        class="demo-mobile-nav__panel"
        id="demo-mobile-nav-panel"
        role="dialog"
        aria-modal="true"
        aria-labelledby="demo-mobile-nav-title"
    >
        <div class="demo-mobile-nav__stack" data-mobile-nav-stack>
            {{-- Root: Shop by category --}}
            <div class="demo-mobile-nav__view is-active" data-nav-view="root">
                <header class="demo-mobile-nav__head demo-mobile-nav__head--root">
                    <h2 class="demo-mobile-nav__title" id="demo-mobile-nav-title">Shop by category</h2>
                    <button type="button" class="demo-mobile-nav__close" id="demo-mobile-nav-close" aria-label="Close menu">
                        @include('demo.partials.icon', ['name' => 'close'])
                    </button>
                </header>

                <div class="demo-mobile-nav__scroll">
                    @php
                        $mobileDepartments = \App\Support\PhotoMenu::items();
                        foreach ($mobileDepartments as $index => $department) {
                            $mobileDepartments[$index]['label'] = match ($department['label']) {
                                'All plants' => 'Garden Plants',
                                'Pots & garden' => \App\Support\PhotoMenu::isV2() ? 'Pots & garden' : 'Outdoor Living',
                                default => $department['label'],
                            };
                        }
                    @endphp
                    @include('demo.partials.photo-menu-mobile')
                    <ul class="demo-mobile-nav__list" role="list">
                        @foreach ($shop_menu as $deptIndex => $dept)
                            <li>
                                <button
                                    type="button"
                                    class="demo-mobile-nav__row"
                                    data-nav-open="dept-{{ $deptIndex }}"
                                    aria-label="Browse {{ $dept['title'] }}"
                                >
                                    @if (! empty($dept['image']))
                                        <span class="demo-mobile-nav__icon" aria-hidden="true">
                                            <img src="{{ asset($dept['image']) }}" alt="" width="28" height="28" loading="lazy" decoding="async">
                                        </span>
                                    @endif
                                    <span class="demo-mobile-nav__label">{{ $dept['title'] }}</span>
                                    <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="demo-mobile-nav__divider" role="presentation"></div>

                    <ul class="demo-mobile-nav__list demo-mobile-nav__list--plain" role="list">
                        <li>
                            <a href="{{ route('demo.sale') }}" class="demo-mobile-nav__row demo-mobile-nav__row--link demo-mobile-nav__row--sale">
                                <span class="demo-mobile-nav__label">Deals</span>
                                <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('demo.new') }}" class="demo-mobile-nav__row demo-mobile-nav__row--link">
                                <span class="demo-mobile-nav__label">New arrivals</span>
                                <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                            </a>
                        </li>
                        <li class="pmm-legacy-season">
                            <a href="{{ route('demo.christmas') }}" class="demo-mobile-nav__row demo-mobile-nav__row--link">
                                <span class="demo-mobile-nav__label">Christmas</span>
                                <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('demo.tv-live') }}" class="pmm__row demo-mobile-nav__row demo-mobile-nav__row--link">
                                <img class="pmm__tv-logo" src="{{ asset('images/icons/icon-yg-tv.png') }}" alt="" width="44" height="44">
                                <span class="demo-mobile-nav__label">YouGarden TV</span>
                                <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('demo.plant-finder') }}" class="pmm__row demo-mobile-nav__row demo-mobile-nav__row--link">
                                <span class="pmm__symbol pmm__symbol--finder" aria-hidden="true">
                                    <svg width="30" height="30" viewBox="0 0 32 32">
                                        <circle cx="13" cy="13" r="10" fill="white" stroke="currentColor" stroke-width="2"/>
                                        <path d="M20 20l8 8" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                                        <path d="M8 17Q4 9 19 7Q19 21 8 17" fill="#69a638"/>
                                        <path d="M7 19l8-8" stroke="#264f1c" stroke-width="1.6" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <span class="demo-mobile-nav__label">Plant finder</span>
                                <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('demo.blog') }}" class="pmm__row demo-mobile-nav__row demo-mobile-nav__row--link">
                                <span class="pmm__symbol pmm__symbol--tips" aria-hidden="true">
                                    <svg width="30" height="30" viewBox="0 0 32 32">
                                        <path d="M16 27Q10 23 2 25V10Q10 8 16 12Q22 8 30 10V25Q22 23 16 27Z" fill="#fff" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                        <path d="M16 26V12M6 15l6 1M6 19l6 1M20 16l6-1M20 20l6-1" stroke="#639040" stroke-width="1.6" stroke-linecap="round"/>
                                        <path d="M16 11Q9 11 8 4Q15 4 16 11" fill="#599336"/>
                                        <path d="M16 11Q16 2 25 2Q24 10 16 11" fill="#89b747"/>
                                    </svg>
                                </span>
                                <span class="demo-mobile-nav__label">Gardening tips</span>
                                <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                            </a>
                        </li>
                    </ul>

                    <div class="demo-mobile-nav__divider" role="presentation"></div>

                    <ul class="demo-mobile-nav__list demo-mobile-nav__list--footer" role="list">
                        <li>
                            <a href="https://support.yougarden.com/support/home" class="pmm__row demo-mobile-nav__row demo-mobile-nav__row--link" target="_blank" rel="noopener">
                                <span class="pmm__symbol" aria-hidden="true">
                                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14v-3a9 9 0 0 1 18 0v5q0 5-7 5h-2M3 11h4v6H5q-2 0-2-2ZM21 11h-4v6h4"/></svg>
                                </span>
                                <span class="demo-mobile-nav__label">Contact us &amp; support</span>
                                <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            @include('demo.partials.photo-menu-mobile-views')

            {{-- Department + category drill-down panels --}}
            @foreach ($shop_menu as $deptIndex => $dept)
                <div class="demo-mobile-nav__view" data-nav-view="dept-{{ $deptIndex }}" hidden>
                    <header class="demo-mobile-nav__head demo-mobile-nav__head--sub">
                        <button type="button" class="demo-mobile-nav__back" data-nav-back aria-label="Back to categories">
                            <span class="demo-mobile-nav__back-icon" aria-hidden="true"></span>
                            Back
                        </button>
                        <h2 class="demo-mobile-nav__subtitle">{{ $dept['title'] }}</h2>
                    </header>
                    <div class="demo-mobile-nav__scroll">
                        <a href="{{ $dept['url'] }}" class="demo-mobile-nav__view-all">
                            View all {{ $dept['title'] }}
                        </a>
                        <ul class="demo-mobile-nav__list demo-mobile-nav__list--plain" role="list">
                            @foreach ($dept['children'] ?? [] as $catIndex => $cat)
                                <li>
                                    @if (! empty($cat['children']))
                                        <button
                                            type="button"
                                            class="demo-mobile-nav__row"
                                            data-nav-open="dept-{{ $deptIndex }}-cat-{{ $catIndex }}"
                                            aria-label="Browse {{ $cat['label'] }}"
                                        >
                                            @if (! empty($cat['image']))
                                                <span class="demo-mobile-nav__icon" aria-hidden="true">
                                                    <img src="{{ asset($cat['image']) }}" alt="" width="28" height="28" loading="lazy" decoding="async">
                                                </span>
                                            @endif
                                            <span class="demo-mobile-nav__label">{{ $cat['label'] }}</span>
                                            <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                                        </button>
                                    @else
                                        <a href="{{ $cat['url'] }}" class="demo-mobile-nav__row demo-mobile-nav__row--link">
                                            @if (! empty($cat['image']))
                                                <span class="demo-mobile-nav__icon" aria-hidden="true">
                                                    <img src="{{ asset($cat['image']) }}" alt="" width="28" height="28" loading="lazy" decoding="async">
                                                </span>
                                            @endif
                                            <span class="demo-mobile-nav__label">{{ $cat['label'] }}</span>
                                            <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                @foreach ($dept['children'] ?? [] as $catIndex => $cat)
                    @if (! empty($cat['children']))
                        <div class="demo-mobile-nav__view" data-nav-view="dept-{{ $deptIndex }}-cat-{{ $catIndex }}" hidden>
                            <header class="demo-mobile-nav__head demo-mobile-nav__head--sub">
                                <button type="button" class="demo-mobile-nav__back" data-nav-back aria-label="Back to {{ $dept['title'] }}">
                                    <span class="demo-mobile-nav__back-icon" aria-hidden="true"></span>
                                    Back
                                </button>
                                <h2 class="demo-mobile-nav__subtitle">{{ $cat['label'] }}</h2>
                            </header>
                            <div class="demo-mobile-nav__scroll">
                                <a href="{{ $cat['url'] }}" class="demo-mobile-nav__view-all">
                                    View all {{ $cat['label'] }}
                                </a>
                                <ul class="demo-mobile-nav__list demo-mobile-nav__list--plain" role="list">
                                    @foreach ($cat['children'] as $sub)
                                        <li>
                                            <a href="{{ $sub['url'] }}" class="demo-mobile-nav__row demo-mobile-nav__row--link">
                                                <span class="demo-mobile-nav__label">{{ $sub['label'] }}</span>
                                                <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endforeach
        </div>
    </aside>
</div>
