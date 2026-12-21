{{-- New category menu, phones and tablets: top of the menu's first screen. The pages behind each row are in photo-menu-mobile-views --}}
<div class="pmm">
    <nav class="pmm__quick" aria-label="Personal links">
        <a href="{{ route('demo.home') }}">Home</a>
        <a href="{{ route($accountLoggedIn ? 'demo.account.home' : 'demo.account.login') }}">My account</a>
        @unless ($accountLoggedIn)
            <a href="{{ route('demo.account.register') }}">Register</a>
        @endunless
    </nav>
    <div class="pmm__top">
        @foreach (array_reverse(\App\Support\PhotoMenu::doc()['buttons']) as $button)
            <a class="{{ $button['colour'] === 'red' ? 'pmm__sale' : 'pmm__new' }}" href="{{ $button['url'] }}">{{ $button['label'] }}</a>
        @endforeach
    </div>
    <details class="pmm__group pmm__season">
        <summary class="demo-mobile-nav__row">Christmas</summary>
        <ul>
            <li><a href="{{ route('demo.christmas') }}">Shop all Christmas</a></li>
            @foreach (\App\Cms\Categories::children('outdoor-living/gifts/christmas') as $path)
                <li><a href="{{ \App\Cms\Categories::url($path) }}">{{ str_ends_with($path, '/trees-wreaths-garlands-and-plants') ? 'Trees, wreaths, garlands & plants' : \App\Cms\Categories::find($path)['title'] }}</a></li>
            @endforeach
        </ul>
    </details>
    <ul class="demo-mobile-nav__list" role="list">
        @foreach ($mobileDepartments as $item)
            <li>
                <button type="button" class="demo-mobile-nav__row pmm__row" data-nav-open="{{ $item['id'] }}" aria-label="Browse {{ $item['label'] }}">
                    <img data-src="{{ $item['phone_image'] }}" alt="" width="52" height="52">
                    <span class="demo-mobile-nav__label">{{ $item['label'] }}</span>
                    <span class="demo-mobile-nav__chev" aria-hidden="true"></span>
                </button>
            </li>
        @endforeach
    </ul>
    <div class="pmm__personal">
        <a class="pmm__wish" href="{{ route('demo.wishlist') }}">
            <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                <path d="M12 21C10 19 2 14 2 8.5A5.5 5.5 0 0 1 12 5.4a5.5 5.5 0 0 1 10 3.1C22 14 14 19 12 21Z"/>
            </svg>
            Wishlist <span data-wish-count></span>
        </a>
        <a class="pmm__club" href="{{ route('demo.club') }}"><span aria-hidden="true">★</span> {{ $accountClubMember || !empty($cart['club_member']) ? 'Club benefits' : 'Join the Club' }}</a>
    </div>
</div>
