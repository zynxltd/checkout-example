@extends('cms.layout')
@section('title', 'Start')
@section('main')
<div class="head"><h1>What would you like to change?</h1></div>
@if (\App\Http\Controllers\CmsAuth::openLocally())
    <p class="note">You are on your own computer, so no password is needed. Set <code>CMS_PASSWORD</code> before using the CMS anywhere else.</p>
@endif
<ul class="jobs">
    @foreach ([
        ['Change the home page banners', 'Pictures, words, buttons and when each one shows', route('cms.edit', 'home').'#banners'],
        ['Change a price or stock', 'Edit straight from the product list', route('cms.list', 'products')],
        ['Add a product', 'It stays hidden until you set it to Live', route('cms.list', 'products').'#add'],
        ['Change the menu bar', 'Buttons, photos, offers and links', route('cms.edit', 'menu')],
        ['Choose what is in the sale', 'Products, order and badges', route('cms.edit', 'listing/sale').'#products'],
        ['Write a blog post', 'Or add an information page', route('cms.list', 'pages').'#add'],
    ] as [$job, $note, $url])
        <li><a href="{{ $url }}"><strong>{{ $job }}</strong><span>{{ $note }}</span></a></li>
    @endforeach
</ul>
<p class="help">Looking at the shop? Press <strong>Edit this page</strong> at the bottom of any page to come straight to the right place here.</p>
<div class="two">
    <section>
        <h2>Changed lately</h2>
        @forelse ($recent as $r)
            @if ($loop->first)<ul class="plain">@endif
            <li><a href="{{ route('cms.edit', $r['key']) }}">{{ $r['title'] }}</a><span>{{ $r['when'] }}</span></li>
            @if ($loop->last)</ul>@endif
        @empty
            <p class="empty">Nothing changed yet. Everything shows its starting content.</p>
        @endforelse
    </section>
    <section>
        <h2>Worth a look</h2>
        @forelse ($todo as [$n, $one, $many, $url])
            @if ($loop->first)<ul class="plain">@endif
            <li><a href="{{ $url }}">{{ $n }} {{ $n === 1 ? $one : $many }}</a></li>
            @if ($loop->last)</ul>@endif
        @empty
            <p class="empty">Nothing needs you right now.</p>
        @endforelse
    </section>
</div>
@endsection
