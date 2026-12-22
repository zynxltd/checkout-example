{{-- New category menu, desktop. Opening, keyboard and closing come from yg-header-v2.js (same .yh__item markup). Data: App\Support\PhotoMenu · Styles: css/yg-photo-menu.css --}}
@php($v2 = \App\Support\PhotoMenu::isV2())
<ul class="yh__list pm{{ $v2 ? ' pm--v2' : '' }}">
    @foreach (\App\Support\PhotoMenu::items() as $item)
        <li class="yh__item has-panel pm__{{ $item['id'] }}" data-yh-item>
            <a class="yh__top" href="{{ $item['url'] }}" aria-expanded="false" aria-controls="{{ $item['id'] }}">{{ $item['label'] }}<span class="yh__ico yh__caret" aria-hidden="true">{!! $yhIcons['chev'] !!}</span></a>
            <div class="yh__panel" id="{{ $item['id'] }}" role="region" aria-label="{{ $item['label'] }}">
                <div class="pm__in">
                    @if ($v2)
                        {{-- Version 2: the whole range first. Most visits to a department stop at its main page --}}
                        <div class="pm__head"><strong>{{ $item['label'] }}</strong><a class="pm__shop" href="{{ $item['url'] }}">Shop all {{ $item['label'] === 'More plants' ? 'garden plants' : lcfirst($item['label']) }}</a></div>
                    @endif
                    <div class="pm__lead">
                        <ul class="pm__photos">
                            @foreach ($item['photos'] as $p)
                                {{-- data-src: the photos only load when a menu is first opened --}}
                                <li><a href="{{ $p['url'] }}"><img data-src="{{ $p['image'] }}" alt="" width="104" height="104">{{ $p['label'] }}</a></li>
                            @endforeach
                        </ul>
                        @if ($item['offer']['title'])
                        <a class="pm__offer" href="{{ $item['offer']['url'] }}"><img data-src="{{ $item['offer']['image'] }}" alt="" width="200" height="170"><strong>{{ $item['offer']['title'] }}</strong><span>Shop now</span></a>
                        @endif
                    </div>
                    <div class="pm__cols" style="--cols: {{ count($item['columns']) }}">
                        @foreach ($item['columns'] as $column)
                            <div>
                                @foreach ($column as $group)
                                    <p class="pm__title">@if ($group['url'])<a href="{{ $group['url'] }}">{{ $group['title'] }}</a>@else{{ $group['title'] }}@endif</p>
                                    <ul class="pm__links">
                                        @foreach ($group['links'] as $l)
                                            <li><a href="{{ $l['url'] }}">{{ $l['label'] }}</a></li>
                                        @endforeach
                                    </ul>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                    @unless ($v2)<a class="pm__all" href="{{ $item['url'] }}">Shop all{{ $item['label'] === 'All plants' ? ' plants' : ' '.lcfirst($item['label']) }}</a>@endunless
                </div>
            </div>
        </li>
    @endforeach
    @foreach (\App\Support\PhotoMenu::doc()['buttons'] as $button)
        <li class="yh__item {{ $button['colour'] === 'red' ? 'pm__sale' : 'pm__new' }}"><a class="yh__top" href="{{ $button['url'] }}">{{ $button['label'] }}</a></li>
    @endforeach
</ul>
