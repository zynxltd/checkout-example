@foreach (\App\Support\PhotoMenu::items() as $item)
    <div class="demo-mobile-nav__view" data-nav-view="{{ $item['id'] }}" hidden>
        <header class="demo-mobile-nav__head demo-mobile-nav__head--sub">
            <button type="button" class="demo-mobile-nav__back" data-nav-back aria-label="Back to categories"><span class="demo-mobile-nav__back-icon" aria-hidden="true"></span>Back</button>
            <h2 class="demo-mobile-nav__subtitle">{{ $item['label'] }}</h2>
        </header>
        <div class="demo-mobile-nav__scroll">
            <a href="{{ $item['url'] }}" class="demo-mobile-nav__view-all" target="_blank" rel="noopener">View all {{ $item['label'] === 'All plants' ? 'plants' : lcfirst($item['label']) }}</a>
            <ul class="demo-mobile-nav__list demo-mobile-nav__list--plain" role="list">
                @foreach ($item['photos'] as $p)
                    <li><a href="{{ $p['url'] }}" class="demo-mobile-nav__row demo-mobile-nav__row--link pmm__row" target="_blank" rel="noopener"><img data-src="{{ $p['image'] }}" alt="" width="52" height="52"><span class="demo-mobile-nav__label">{{ $p['label'] }}</span><span class="demo-mobile-nav__chev" aria-hidden="true"></span></a></li>
                @endforeach
            </ul>
            @foreach (array_merge(...$item['columns']) as $group)
                <details class="pmm__group">
                    <summary class="demo-mobile-nav__row"><span class="demo-mobile-nav__label">{{ $group['title'] }}</span><span class="pmm__plus" aria-hidden="true"></span></summary>
                    <ul role="list">
                        @if ($group['url'])
                            <li><a href="{{ $group['url'] }}" target="_blank" rel="noopener"><strong>View all {{ lcfirst($group['title']) }}</strong></a></li>
                        @endif
                        @foreach ($group['links'] as $l)
                            <li><a href="{{ $l['url'] }}" target="_blank" rel="noopener">{{ $l['label'] }}</a></li>
                        @endforeach
                    </ul>
                </details>
            @endforeach
        </div>
    </div>
@endforeach
