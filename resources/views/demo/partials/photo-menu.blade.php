{{-- New category menu, desktop. Opening, keyboard and closing come from yg-header-v2.js (same .yh__item markup). Data: App\Support\PhotoMenu · Styles: css/yg-photo-menu.css --}}
<ul class="yh__list pm">
    @foreach (\App\Support\PhotoMenu::items() as $item)
        <li class="yh__item has-panel pm__{{ $item['id'] }}" data-yh-item>
            <a class="yh__top" href="{{ $item['url'] }}" target="_blank" rel="noopener" aria-expanded="false" aria-controls="{{ $item['id'] }}">{{ $item['label'] }}<span class="yh__ico yh__caret" aria-hidden="true">{!! $yhIcons['chev'] !!}</span></a>
            <div class="yh__panel" id="{{ $item['id'] }}" role="region" aria-label="{{ $item['label'] }}">
                <div class="pm__in">
                    <div class="pm__lead">
                        <ul class="pm__photos">
                            @foreach ($item['photos'] as $p)
                                {{-- data-src: the photos only load when a menu is first opened --}}
                                <li><a href="{{ $p['url'] }}" target="_blank" rel="noopener"><img data-src="{{ $p['image'] }}" alt="" width="104" height="104">{{ $p['label'] }}</a></li>
                            @endforeach
                        </ul>
                        <a class="pm__offer" href="{{ $item['offer']['url'] }}" target="_blank" rel="noopener"><img data-src="{{ $item['offer']['image'] }}" alt="" width="200" height="170"><strong>{{ $item['offer']['title'] }}</strong><span>Shop now</span></a>
                    </div>
                    <div class="pm__cols" style="--cols: {{ count($item['columns']) }}">
                        @foreach ($item['columns'] as $column)
                            <div>
                                @foreach ($column as $group)
                                    <p class="pm__title">@if ($group['url'])<a href="{{ $group['url'] }}" target="_blank" rel="noopener">{{ $group['title'] }}</a>@else{{ $group['title'] }}@endif</p>
                                    <ul class="pm__links">
                                        @foreach ($group['links'] as $l)
                                            <li><a href="{{ $l['url'] }}" target="_blank" rel="noopener">{{ $l['label'] }}</a></li>
                                        @endforeach
                                    </ul>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                    <a class="pm__all" href="{{ $item['url'] }}" target="_blank" rel="noopener">Shop all{{ $item['label'] === 'All plants' ? ' plants' : ' '.lcfirst($item['label']) }}</a>
                </div>
            </div>
        </li>
    @endforeach
    <li class="yh__item pm__new"><a class="yh__top" href="{{ route('demo.new') }}">New</a></li>
    <li class="yh__item pm__sale"><a class="yh__top" href="{{ route('demo.sale') }}">Sale <small>from 49p</small></a></li>
</ul>
