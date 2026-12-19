@extends('cms.layout')
@section('title', 'Home')
@section('main')
<h1>What would you like to change?</h1>
@if (\App\Http\Controllers\CmsAuth::openLocally())
    <p class="note">You are on your own computer, so no password is needed. Set <code>CMS_PASSWORD</code> before using the CMS anywhere else.</p>
@endif
<div class="cards">
    <a href="{{ route('cms.edit', 'home') }}"><strong>Home page</strong><span>Banners, categories, product tabs and tips</span></a>
    <a href="{{ route('cms.list', 'products') }}"><strong>Products</strong><span>{{ $counts['products'] }} products: prices, pictures, packs and words</span></a>
    <a href="{{ route('cms.edit', 'menu') }}"><strong>Menu bar</strong><span>Buttons, photos, offers and links</span></a>
    <a href="{{ route('cms.list', 'categories') }}"><strong>Categories</strong><span>{{ $counts['categories'] }} categories and what shows in them</span></a>
    <a href="{{ route('cms.list', 'pages') }}"><strong>Information and blog</strong><span>{{ $counts['pages'] }} pages: delivery, policies, help and posts</span></a>
    <a href="{{ route('cms.edit', 'footer') }}"><strong>Footer</strong><span>Guarantee, links, social icons and company details</span></a>
</div>
@endsection
