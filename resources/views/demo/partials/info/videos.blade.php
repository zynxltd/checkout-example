<a class="cp-tv" href="{{ route('demo.tv-live') }}">
    <span><strong>YouGarden TV</strong> Live from the Potting Shed every Thursday from 2pm and Sunday from 11am</span><b>Watch the show</b>
</a>
<ul class="cp-videos">
    @foreach (\App\Cms\InfoContent::all()['videos'] as $video)
        <li>
            <button type="button" data-cp-film="{{ $video['vimeo'] }}" aria-label="Play: {{ $video['title'] }}"><img src="{{ $video['image'] }}" alt="" width="320" height="180" loading="lazy"></button>
            <h2>{{ $video['title'] }}</h2>
            @if ($video['text'] !== $video['title'])<p>{{ $video['text'] }}</p>@endif
        </li>
    @endforeach
</ul>
<dialog class="cp-film" aria-label="Video"><form method="dialog"><button type="submit" aria-label="Close video">×</button></form><div></div></dialog>
