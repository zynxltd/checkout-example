@extends('cms.layout')
@php
    $names = ['products' => ['Products', 'product', 'name or SKU'], 'pages' => ['Information and blog', 'page', 'title'], 'categories' => ['Categories', 'category', 'name']];
    [$title, $one, $by] = $names[$type];
    $filters = ['' => 'All', 'edited' => 'Edited', 'hidden' => 'Hidden'] + ($type === 'products' ? ['out' => 'Out of stock'] : []);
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
<form class="find" method="get">
    <input type="search" name="q" value="{{ $q }}" placeholder="Search by {{ $by }}" aria-label="Search by {{ $by }}">
    @if ($show)<input type="hidden" name="show" value="{{ $show }}">@endif
    <button type="submit" class="btn btn--line">Search</button>
    <span class="find__tabs">
        @foreach ($filters as $k => $label)
            <a href="{{ route('cms.list', ['type' => $type] + array_filter(['q' => $q, 'show' => $k])) }}" @if ($show === $k) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </span>
</form>
@if ($rows->isEmpty())
    <p class="empty">Nothing matches. <a href="{{ route('cms.list', $type) }}">Show everything</a></p>
@else
    <ul class="rows">
        @foreach ($rows as $row)
            <li>
                @if ($type !== 'pages')<span class="rows__img">@if ($row['image'])<img src="{{ asset($row['image']) }}" alt="" width="48" height="48" loading="lazy">@endif</span>@endif
                <a class="rows__name" href="{{ route('cms.edit', $row['key']) }}">{{ $row['title'] }}<small>{{ $row['sub'] }}</small></a>
                @if ($row['status'] === 'hidden')<span class="tag tag--grey">Hidden</span>@endif
                @if ($row['out'])<span class="tag tag--red">Out of stock</span>@endif
                @if ($row['edited'])<span class="tag">Edited</span>@endif
                <a class="rows__view" href="{{ $row['url'] }}" target="_blank" aria-label="View {{ $row['title'] }}">View</a>
            </li>
        @endforeach
    </ul>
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
document.querySelector('[data-add]').addEventListener('click', function () {
    var box = document.getElementById('add');
    box.hidden = ! box.hidden;
    this.setAttribute('aria-expanded', ! box.hidden);
    if (! box.hidden) box.querySelector('input:not([type=hidden])').focus();
});
</script>
@endpush
