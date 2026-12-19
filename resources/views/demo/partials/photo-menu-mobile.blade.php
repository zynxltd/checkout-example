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
</div>
