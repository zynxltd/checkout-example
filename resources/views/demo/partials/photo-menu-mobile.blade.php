{{-- New category menu, phones and tablets: top of the menu's first screen. The pages behind each row are in photo-menu-mobile-views --}}
<div class="pmm">
    <div class="pmm__top">
        @foreach (array_reverse(\App\Support\PhotoMenu::doc()['buttons']) as $button)
            <a class="{{ $button['colour'] === 'red' ? 'pmm__sale' : 'pmm__new' }}" href="{{ $button['url'] }}">{{ $button['label'] }}</a>
        @endforeach
    </div>
    <ul class="demo-mobile-nav__list" role="list">
        @php($rows = \App\Support\PhotoMenu::items())
        @foreach ([...array_slice($rows, 1), $rows[0]] as $item)
            <li>
                <button type="button" class="demo-mobile-nav__row pmm__row" data-nav-open="{{ $item['id'] }}" aria-label="Browse {{ $item['label'] }}">
                    <img data-src="{{ $item['phone_image'] }}" alt="" width="52" height="52">
                    <span class="demo-mobile-nav__label">{{ $item['label'] }}</span>
                    <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                </button>
            </li>
        @endforeach
    </ul>
    <a class="pmm__wish" href="{{ route('demo.wishlist') }}"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M12 20.3S3.8 15.2 3.8 9.4A4.5 4.5 0 0 1 12 6.8a4.5 4.5 0 0 1 8.2 2.6c0 5.8-8.2 10.9-8.2 10.9z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>My wishlist <span data-wish-count></span></a>
</div>
