@extends('cms.layout')
@section('title', $doc['title'])
@section('main')
<div class="bar">
    <div>
        @if ($doc['back'])<a class="bar__back" href="{{ route('cms.list', $doc['back']) }}">‹ {{ ['products' => 'Products', 'pages' => 'Information and blog', 'categories' => 'Categories'][$doc['back']] }}</a>@endif
        <h1 data-doc-title>{{ $doc['title'] }}</h1>
    </div>
    <span class="bar__state" data-state role="status"></span>
    <a class="btn btn--line" href="{{ $doc['preview'] }}" target="_blank" data-preview>View page</a>
    <button type="button" class="btn" data-save>Save</button>
</div>
@if ($doc['help'])<p class="help">{{ $doc['help'] }}</p>@endif
<p class="note note--bad" data-problem role="alert" hidden></p>
<form data-editor novalidate><noscript>The editor needs JavaScript.</noscript></form>
<div class="foot">
    {{-- cms.js shows these as soon as there is something to undo or reset --}}
        <form data-undo @if (! $undo) hidden @endif method="post" action="{{ route('cms.undo', $doc['key']) }}" data-confirm="Go back to the version before the last save?">@csrf<button type="submit" class="btn btn--line">Undo last save</button></form>
    @if ($doc['deletable'])
        <form method="post" action="{{ route('cms.reset', $doc['key']) }}" data-confirm="Delete {{ $doc['title'] }}? It will disappear from the site.">@csrf @method('delete')<button type="submit" class="btn btn--bad">Delete</button></form>
    @else
        <form data-reset @if (! $edited) hidden @endif method="post" action="{{ route('cms.reset', $doc['key']) }}" data-confirm="Throw away every edit here and go back to the starting content?">@csrf @method('delete')<button type="submit" class="btn btn--line">Reset to starting content</button></form>
    @endif
</div>
@endsection
@push('scripts')
<script>
window.CMS = {{ Illuminate\Support\Js::from(['fields' => $doc['fields'], 'data' => $doc['data'], 'rev' => $rev, 'save' => route('cms.save', $doc['key']), 'choices' => route('cms.choices'), 'pictures' => route('cms.pictures'), 'upload' => route('cms.upload')]) }};
</script>
<script src="{{ asset('js/cms.js') }}?v={{ \App\Support\AssetVersion::of('js/cms.js') }}"></script>
@endpush
