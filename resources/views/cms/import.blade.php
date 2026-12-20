@extends('cms.layout')
@section('title', 'Fill in products')
@section('main')
<div class="head"><h1>Fill in products from yougarden.com</h1></div>
<p class="help">Copies photos, video, key points, features, calendar, description, care, tips and packs from each product's live page. Names, prices and ratings stay as they are, and so does anything you have edited here. Nothing on the live site changes.</p>
<p><button type="button" class="btn" data-run="media">Fill missing galleries, features and calendars ({{ count($media) }})</button></p>
<p><button type="button" class="btn" data-run="missing">{{ count($missing) ? 'Import full content for '.count($missing).' products' : 'Everything is filled in' }}</button>
    <button type="button" class="link" data-run="all">Refresh all {{ count($skus) }}</button></p>
<p class="note" role="status" data-progress hidden></p>
@endsection
@push('scripts')
<script>
(function () {
    var lists = { missing: {{ Illuminate\Support\Js::from($missing) }}, all: {{ Illuminate\Support\Js::from($skus) }} };
    lists.media = {{ Illuminate\Support\Js::from($media) }};
    var note = document.querySelector('[data-progress]'), token = document.querySelector('meta[name="csrf-token"]').content;
    document.querySelectorAll('[data-run]').forEach(function (b) {
        b.disabled = ! lists[b.dataset.run].length;
        b.addEventListener('click', async function () {
            var todo = lists[b.dataset.run], done = 0, none = [], failed = [];
            document.querySelectorAll('[data-run]').forEach(function (x) { x.disabled = true; });
            note.hidden = false;
            for (var i = 0; i < todo.length; i++) { // one at a time, with a pause, to go easy on the live site
                note.textContent = 'Working: ' + (i + 1) + ' of ' + todo.length + '. Keep this page open.';
                try {
                    var r = await fetch('{{ url('/cms/import') }}/' + todo[i] + (b.dataset.run === 'media' ? '?media=1' : ''), { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token } });
                    if (! r.ok) {
                        failed.push(todo[i]);
                        if (failed.length === 3 && i === 2) {
                            note.textContent = 'Import paused. The first three requests failed. Check the connection and reload.';
                            return;
                        }
                    }
                    else if ((await r.json()).found) done++;
                    else none.push(todo[i]);
                } catch (e) { failed.push(todo[i]); }
                await new Promise(function (ok) { setTimeout(ok, 300); });
            }
            note.textContent = 'Finished. ' + done + ' filled in.' + (none.length ? ' Not on yougarden.com: ' + none.join(', ') + '.' : '') + (failed.length ? ' Could not be read, try again later: ' + failed.join(', ') + '.' : '');
        });
    });
})();
</script>
@endpush
