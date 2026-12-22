<ul class="cp-social">
    @foreach (['youtube' => ['YouTube', 'YouGarden', 'Our live shows and how-to films'], 'facebook' => ['Facebook', 'YouGardenUK', 'News, offers and other gardeners'], 'instagram' => ['Instagram', 'yougardenuk', 'Plants looking their best'], 'pinterest' => ['Pinterest', 'yougardenltd', 'Ideas to save for your own garden']] as $id => [$name, $handle, $what])
        <li id="{{ $id }}" class="cp-social__{{ $id }}"><h2>{{ $name }}</h2><p>{{ $what }}</p><p>Search for <strong>{{ $handle }}</strong></p></li>
    @endforeach
</ul>
