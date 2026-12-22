@extends('cms.layout')
@section('title', 'Dashboard')
@section('main')
<div class="head">
    <h1>Store dashboard</h1>
    <a class="btn" href="{{ route('cms.list', 'products') }}#add">+ Add product</a>
</div>
<nav class="store-counts" aria-label="Catalogue overview">
    @foreach($overview as [$label, $count, $url])
        <a href="{{ $url }}" @class(['stock-alert' => $label === 'Out of stock' && $count > 0])>
            <span>{{ $label }}</span><strong>{{ number_format($count) }}</strong>
        </a>
    @endforeach
</nav>
<h2>Quick actions</h2>
<ul class="jobs">
    @foreach ([
        ['Homepage banners', 'Edit images, links and schedules', route('cms.edit', 'home').'#banners'],
        ['Prices and stock', 'View prices and update stock', route('cms.list', 'products')],
        ['Categories', 'Organise the product catalogue', route('cms.list', 'categories')],
        ['Navigation menu', 'Buttons, photos, offers and links', route('cms.edit', 'menu-v2')],
        ['Sale products', 'Products, order and badges', route('cms.edit', 'listing/sale').'#products'],
        ['Write a blog post', 'Or add an information page', route('cms.list', 'pages').'#add'],
        ['Header and USPs', 'Edit the promises above the logo', route('cms.edit', 'header')],
        ['Discount Club', 'Membership options and benefits', route('cms.edit', 'club').'#memberships'],
        ['Picture library', 'Find and upload images', route('cms.pictures')],
    ] as [$job, $note, $url])
        <li><a href="{{ $url }}"><strong>{{ $job }}</strong><span>{{ $note }}</span></a></li>
    @endforeach
</ul>
<div class="two store-activity">
    <section>
        <h2>Needs attention</h2>
        @forelse ($todo as [$n, $one, $many, $url])
            @if ($loop->first)<ul class="plain">@endif
            <li><a href="{{ $url }}">{{ $n }} {{ $n === 1 ? $one : $many }}</a></li>
            @if ($loop->last)</ul>@endif
        @empty
            <p class="empty">Nothing needs you right now.</p>
        @endforelse
    </section>
    <section>
        <h2>Recent changes</h2>
        @forelse ($recent as $r)
            @if ($loop->first)<ul class="plain">@endif
            <li><a href="{{ route('cms.edit', $r['key']) }}">{{ $r['title'] }}</a><span>{{ $r['when'] }}</span></li>
            @if ($loop->last)</ul>@endif
        @empty
            <p class="empty">Your saved edits will appear here.</p>
        @endforelse
    </section>
</div>
@if (\App\Http\Controllers\CmsAuth::openLocally())
    <p class="local-access"><strong>Local access</strong> · No password required. Set <code>CMS_PASSWORD</code> before sharing this CMS.</p>
@endif
@endsection
