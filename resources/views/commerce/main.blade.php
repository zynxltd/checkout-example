<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>{{ $pages[$page] }} · YouGarden Commerce</title><link rel="stylesheet" href="/css/commerce.css?v={{filemtime(public_path('css/commerce.css'))}}"></head>
<body>
<header><button id="menu" aria-label="Toggle navigation" aria-expanded="false">☰</button>
<a class="brand" href="{{$base}}"><svg viewBox="0 0 32 32" width="30" fill="#bcf775"><path d="M4 10h24l3 21H1z"/><path d="M10 12Q10 -6 22 12" stroke="#bcf775" fill="none" stroke-width="3"/><path fill="#191919" d="M10 25Q7 15 23 14Q22 28 12 25L19 18Z"/></svg>YouGarden</a>
<button class="search" id="find" aria-haspopup="dialog"><svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="7"/><path d="M15 15l6 6"/></svg><span>Search</span><kbd>⌘ K</kbd></button>
<details><summary><b class="avatar">{{strtoupper(substr($user->name,0,2))}}</b><span>{{$user->name}}</span>⌄</summary><div class="drop panel stack">{{$user->role}}
@if($sample)<a href="/admin/store">Store sign in →</a>@else<form method="post" action="/admin/logout">@csrf<button>Sign out</button></form>@endif
<a href="/">View storefront ↗</a></div></details></header>
@php
$icons=['M3 10L12 3L21 10V21H15V14H9V21H3Z','M3 12L6 4H18L21 12V20H3ZM3 12H9L10 15H14L15 12H21','M9 5L3 11L9 17M3 11H15Q21 11 21 20','M3 4H12L21 13L13 21L3 12ZM8 8h1v1H8Z','M3 7L12 3L21 7V17L12 22L3 17ZM3 7L12 12L21 7M12 12V22','M8 8a4 4 0 1 0 8 0a4 4 0 1 0 -8 0M4 21Q4 14 12 14Q20 14 20 21Z','M4 4H20V20H4ZM8 16L16 8M8 8h1M15 16h1','M4 20V13H7V20ZM11 20V4H14V20ZM18 20V9H21V20Z','M2 12H7L10 4L14 20L17 12H22','M3 5H21V19H3ZM7 9H17M7 13H12'];
@endphp
<aside><div class="store"><b>YG</b><div>YouGarden<small>{{$sample?'Sample workspace':'Online store'}}</small></div></div>
@foreach($pages as $key=>$label)
@if($key==='team' && ($sample||!$owner)) @continue @endif
@if($key==='analytics')<small class="group">Reporting</small>@endif
<a href="{{$base}}/{{$key}}" @class(['active'=>$page===$key])><svg viewBox="0 0 24 24"><path d="{{$icons[$loop->index]}}"/></svg>{{$label}}
@if($key==='orders' || $key==='returns')<small class="count">{{$key==='orders'?$open:$returns}}</small>@endif</a>
@endforeach
<small class="group">Sales channels</small><a href="/">Online store ↗</a>
@if($sample)<a href="/admin/store">Store sign in →</a>@endif</aside>
<main><div class="wrap">
<div class="between heading"><h1>{{$id ? ($order->number??$customer->name??$product['name']??'') : ($page==='home'?'Store overview':$pages[$page])}}</h1>
<div class="row">
@if($sample)<span class="pill amber">Sample data</span>@endif
@if(isset($series))<form><select name="days" aria-label="Report period" onchange="this.form.submit()">@foreach([7,30,90] as $d)<option @selected($days===$d) value="{{$d}}">Last {{$d}} days</option>@endforeach</select></form>@endif
@if(!isset($order) && (isset($series)||isset($listing)||isset($matches)))<a class="button" href="{{request()->fullUrlWithQuery(['csv'=>1])}}">↓ Export CSV</a>@endif
@if(isset($order))<button onclick="window.print()">Print packing slip</button>@endif
</div></div>
@if(session('saved'))<p class="notice" role="status">{{session('saved')}}</p>@endif
@if($errors->any())<p class="notice amber" role="alert">{{$errors->first()}}</p>@endif
@php($bulk = $write && $page === 'orders')
@if(isset($series)) @include('commerce.report')
@elseif(isset($order)||isset($product)||isset($customer)) @include('commerce.detail')
@elseif(isset($listing)||isset($matches))
<section class="panel flush">
@include('commerce.filters')
@include('commerce.table')</section>
@else @include('commerce.manage')
@endif
</div></main>
<dialog id="palette" aria-label="Search store" data-base="{{$base}}">
<div class="row tools"><input autofocus type="search" id="term" maxlength="100" placeholder="Search orders, customers, products and pages" aria-label="Search the store"><button onclick="this.closest('dialog').close()">Esc</button></div>
<nav id="results" aria-live="polite"></nav></dialog>
<script src="/js/commerce.js?v={{filemtime(public_path('js/commerce.js'))}}"></script></body></html>
