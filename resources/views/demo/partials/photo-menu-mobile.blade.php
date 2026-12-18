{{-- New category menu, phones and tablets: top of the menu's first screen. The pages behind each row are in photo-menu-mobile-views --}}
<div class="pmm">
    <div class="pmm__top">
        <a class="pmm__sale" href="{{ route('demo.sale') }}">Sale<small>from 49p</small></a>
        <a class="pmm__new" href="{{ route('demo.new') }}">New<small>just landed</small></a>
    </div>
    <ul class="demo-mobile-nav__list" role="list">
        @php($rows = \App\Support\PhotoMenu::items())
        @foreach ([...array_slice($rows, 1), $rows[0]] as $item)
            <li>
                <button type="button" class="demo-mobile-nav__row pmm__row" data-nav-open="{{ $item['id'] }}" aria-label="Browse {{ $item['label'] }}">
                    <img data-src="{{ $item['label'] === 'Bulbs' ? $item['photos'][2]['image'] : $item['photos'][0]['image'] }}" alt="" width="52" height="52">
                    <span class="demo-mobile-nav__label">{{ $item['label'] }}</span>
                    <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                </button>
            </li>
        @endforeach
    </ul>
</div>
