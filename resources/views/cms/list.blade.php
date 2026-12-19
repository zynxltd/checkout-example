@extends('cms.layout')
@php
    $names = ['products' => ['Products', 'product', 'name or SKU'], 'pages' => ['Information and blog', 'page', 'title'], 'categories' => ['Categories', 'category', 'name']];
    [$title, $one, $by] = $names[$type];
    $filters = ['' => 'All', 'edited' => 'Edited', 'hidden' => 'Hidden'] + ($type === 'products' ? ['out' => 'Out of stock'] : []) + ($type === 'pages' ? ['todo' => 'Needs wording'] : []);
@endphp
@section('title', $title)
@section('main')
<div class="head">
    <h1>{{ $title }}</h1>
    <button type="button" class="btn" data-add aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="add">Add a {{ $one }}</button>
</div>
<form class="add" id="add" method="post" action="{{ route('cms.create', $type) }}" @if (! $errors->any()) hidden @endif>
    @csrf
    <label>{{ $type === 'pages' ? 'Title' : 'Name' }}<input type="text" name="name" value="{{ old('name') }}" maxlength="150" required></label>
    @if ($type === 'products')
        <label>SKU<input type="text" name="sku" value="{{ old('sku') }}" maxlength="20" required></label>
    @elseif ($type === 'pages')
        <label>Kind<select name="kind"><option value="page">Information page</option><option value="blog" @selected(old('kind') === 'blog')>Blog post</option></select></label>
    @else
        <label>Inside<select name="parent"><option value="">Nothing, a main category</option>
            @foreach (\App\Cms\Categories::all() as $path => $c)<option value="{{ $path }}" @selected(old('parent') === $path)>{{ str_repeat('– ', substr_count($path, '/')) }}{{ $c['title'] }}</option>@endforeach
        </select></label>
    @endif
    <button type="submit" class="btn">Create</button>
</form>
@if ($type === 'products' && app()->environment('local'))
    <p class="help"><a href="{{ route('cms.import') }}">Fill in products from yougarden.com</a></p>
@endif
<form class="find" method="get">
    <input type="search" name="q" value="{{ $q }}" placeholder="Search by {{ $by }}" aria-label="Search by {{ $by }}">
    @if ($show)<input type="hidden" name="show" value="{{ $show }}">@endif
    @if ($type === 'products')
        <select name="in" aria-label="Category" data-go>
            <option value="">Every category</option>
            @foreach (\App\Cms\Categories::all() as $path => $c)
                @if (substr_count($path, '/') < 2)<option value="{{ $path }}" @selected($in === $path)>{{ str_repeat('– ', substr_count($path, '/')) }}{{ $c['title'] }}</option>@endif
            @endforeach
        </select>
    @endif
    <button type="submit" class="btn btn--line">Search</button>
    <span class="find__tabs">
        @foreach ($filters as $k => $label)
            <a href="{{ route('cms.list', ['type' => $type] + array_filter(['q' => $q, 'show' => $k, 'in' => $in])) }}" @if ($show === $k) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </span>
</form>
@if ($rows->isEmpty())
    <p class="empty">Nothing matches. <a href="{{ route('cms.list', $type) }}">Show everything</a></p>
@elseif ($tree)
    <p class="help">Open a category to see what is inside it.</p>
    <ul class="rows tree">@include('cms.tree', ['items' => $tree[''], 'tree' => $tree])</ul>
@else
    <p class="help">{{ $rows->total() }} {{ $rows->total() === 1 ? $one : ['product' => 'products', 'page' => 'pages', 'category' => 'categories'][$one] }}@if ($type === 'products'). Prices, stock and status save as soon as you change them.@endif</p>
    <ul class="rows">
        @foreach ($rows as $row)
            <li>
                @if ($type === 'products')<span class="rows__img">@if ($row['image'])<img src="{{ asset($row['image']) }}" alt="" width="48" height="48" loading="lazy">@endif</span>@endif
                <a class="rows__name" href="{{ route('cms.edit', $row['key']) }}">{{ $row['title'] }}<small>{{ $row['sub'] ?? $row['count'].' '.($row['count'] === 1 ? 'product' : 'products') }}</small></a>
                @if ($row['edited'])<span class="tag">Edited</span>@endif
                @if (! empty($row['todo']))<span class="tag tag--red">Needs wording</span>@endif
                @if ($type === 'products')
                    <span class="quick" data-quick="{{ route('cms.quick', $row['sku']) }}">
                        @if ($row['packs'])
                            <a class="quick__packs" href="{{ route('cms.edit', $row['key']) }}">£{{ number_format($row['price'], 2) }}, {{ $row['packs'] }} {{ $row['packs'] === 1 ? 'pack' : 'packs' }}</a>
                        @else
                            <label class="quick__price">£<input type="number" step="0.01" min="0" inputmode="decimal" name="price" value="{{ number_format($row['price'], 2, '.', '') }}" aria-label="Price of {{ $row['title'] }}"></label>
                            <select name="in_stock" aria-label="Stock of {{ $row['title'] }}"><option value="1">In stock</option><option value="0" @selected($row['out'])>Out of stock</option></select>
                        @endif
                        <select name="status" aria-label="Status of {{ $row['title'] }}"><option value="live">Live</option><option value="hidden" @selected($row['status'] === 'hidden')>Hidden</option></select>
                    </span>
                @elseif ($row['status'] === 'hidden')<span class="tag tag--grey">Hidden</span>
                @endif
                <a class="rows__view" href="{{ $row['url'] }}" target="_blank" aria-label="View {{ $row['title'] }}">View</a>
            </li>
        @endforeach
    </ul>
    <p class="toast" role="status" data-toast hidden></p>
    @if ($rows->hasPages())
        <nav class="pages" aria-label="Pages">
            @if ($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}">Previous</a>@endif
            <span>Page {{ $rows->currentPage() }} of {{ $rows->lastPage() }}</span>
            @if ($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}">Next</a>@endif
        </nav>
    @endif
@endif
@endsection
@push('scripts')
<script>
(function () {
    var add = document.querySelector('[data-add]'), box = document.getElementById('add');
    var open = function (on) {
        box.hidden = ! on;
        add.setAttribute('aria-expanded', on);
        if (on) box.querySelector('input:not([type=hidden])').focus();
    };
    add.addEventListener('click', function () { open(box.hidden); });
    if (location.hash === '#add') open(true);
    var go = document.querySelector('[data-go]');
    if (go) go.addEventListener('change', function () { go.form.submit(); });

    var toast = document.querySelector('[data-toast]'), timer;
    var say = function (text, bad) {
        toast.textContent = text;
        toast.classList.toggle('is-bad', !! bad);
        toast.hidden = false;
        clearTimeout(timer);
        timer = setTimeout(function () { toast.hidden = true; }, bad ? 6000 : 2500);
    };
    document.querySelectorAll('[data-quick] :is(input, select)').forEach(function (field) {
        var last = field.value;
        field.addEventListener('change', function () {
            var value = field.value;
            field.disabled = true;
            fetch(field.closest('[data-quick]').dataset.quick, {
                method: 'POST', headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ field: field.name, value: value }),
            }).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (! r.ok) throw new Error(j.message); }); }).then(function () {
                last = value;
                say('Saved: ' + field.closest('li').querySelector('.rows__name').firstChild.textContent.trim());
            }).catch(function (e) {
                field.value = last;
                say('Not saved. ' + (e.message || 'Check your connection and try again.'), true);
            }).finally(function () { field.disabled = false; });
        });
        if (field.type === 'number') field.addEventListener('wheel', function () { field.blur(); }); // scrolling must not change a price
    });
})();
</script>
@endpush
