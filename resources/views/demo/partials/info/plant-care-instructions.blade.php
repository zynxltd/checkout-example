@include('demo.partials.info.posts', ['posts' => array_filter($posts, static fn (array $p): bool => $p['topic'] === 'Plant care')])
<a class="cp-tv" href="{{ route('demo.plant-finder') }}"><span><strong>Plant Finder</strong> Find the right plants for your garden</span><b>Get started</b></a>
