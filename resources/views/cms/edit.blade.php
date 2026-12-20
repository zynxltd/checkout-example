@extends('cms.layout')
@section('title', $doc['title'])
@section('main')
<div class="bar">
    <div>
        @if ($doc['back'])<a class="bar__back" href="{{ route('cms.list', $doc['back']) }}">‹ {{ ['products' => 'Products', 'pages' => 'Information and blog', 'categories' => 'Categories'][$doc['back']] }}</a>@endif
        <h1 data-doc-title>{{ $doc['title'] }}</h1>
    </div>
    <span class="bar__state" data-state role="status"></span>
    <button type="button" class="link" data-discard hidden>Discard changes</button>
    <button type="button" class="btn btn--line" data-preview-toggle aria-expanded="false" aria-controls="preview">Preview</button>
    <button type="button" class="btn" data-save>Save</button>
</div>
@if ($doc['help'])<p class="help">{{ $doc['help'] }}</p>@endif
<p class="note note--bad" data-problem role="alert" hidden></p>
<div class="tabs" role="tablist" aria-label="Parts of this page" data-tabs hidden></div>
<div class="editor-tools">
    <label for="jump-field">Jump to field</label>
    <select id="jump-field"><option value="">Choose a field…</option></select>
    <a href="{{ $doc['preview'] }}" target="_blank" rel="noopener">View saved page ↗</a>
    @if($doc['key'] === 'club')
        <a href="{{ route('demo.club', ['design' => 'live']) }}" target="_blank" rel="noopener">Compare live layout ↗</a>
    @endif
</div>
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
<aside class="prev" id="preview" aria-label="Preview" data-pane hidden>
    <div class="prev__bar">
        <span class="prev__size" role="group" aria-label="Preview size"><button type="button" data-size="phone" aria-pressed="true">Phone</button><button type="button" data-size="desktop" aria-pressed="false">Desktop</button></span>
        <a href="{{ $doc['preview'] }}" target="_blank" data-preview>Open saved page</a>
        <button type="button" class="link" data-preview-close>Close</button>
    </div>
    <p class="prev__tip" data-preview-tip role="status">Click anything in the preview to edit it.</p>
    <div class="prev__stage" data-stage></div>
</aside>
@endsection
@push('scripts')
<script>
window.CMS = {{ Illuminate\Support\Js::from(['fields' => $doc['fields'], 'data' => $doc['data'], 'rev' => $rev, 'sections' => $sections, 'preview' => $doc['preview'], 'draft' => route('cms.draft', $doc['key'], false), 'key' => $doc['key'], 'editBase' => url('/cms/edit'), 'save' => route('cms.save', $doc['key']), 'choices' => route('cms.choices'), 'pictures' => route('cms.pictures'), 'upload' => route('cms.upload')]) }};
</script>
<script src="{{ asset('js/cms.js') }}?v={{ \App\Support\AssetVersion::of('js/cms.js') }}"></script>
@endpush
