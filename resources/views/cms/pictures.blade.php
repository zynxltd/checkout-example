@extends('cms.layout')
@section('title', 'Pictures')
@section('main')
<div class="head"><h1>Pictures</h1></div>
<form class="add" method="post" action="{{ route('cms.upload') }}" enctype="multipart/form-data">
    @csrf
    <label>Add a picture<input type="file" name="picture" accept="image/jpeg,image/png,image/webp,image/gif" required></label>
    <button type="submit" class="btn">Upload</button>
</form>
<h2>Uploaded</h2>
@if ($uploaded->isEmpty())
    <p class="empty">Nothing uploaded yet. You can also upload while editing a page or product.</p>
@else
    <ul class="pics">
        @foreach ($uploaded as $p)
            <li><img src="{{ $p['src'] }}" alt="" loading="lazy"><span>{{ $p['name'] }}</span>
                <form method="post" action="{{ route('cms.pictures.delete', $p['name']) }}" data-confirm="Delete this picture?">@csrf @method('delete')<button type="submit">Delete</button></form></li>
        @endforeach
    </ul>
@endif
<h2>Already on the site</h2>
<ul class="pics">
    @foreach ($site as $p)<li><img src="{{ $p['src'] }}" alt="" loading="lazy"><span>{{ $p['name'] }}</span></li>@endforeach
</ul>
@endsection
