@foreach ($items as $row)
    @php $inside = $tree[$row['path']] ?? []; @endphp
    <li>
        @if ($inside)<details><summary aria-label="{{ $row['title'] }}, {{ count($inside) }} inside">@else<div class="tree__row">@endif
            <a class="rows__name" href="{{ route('cms.edit', $row['key']) }}">{{ $row['title'] }}</a>
            <span class="tree__count">{{ $row['count'] }} {{ $row['count'] === 1 ? 'product' : 'products' }}</span>
            @if ($row['edited'])<span class="tag">Edited</span>@endif
            @if ($row['status'] === 'hidden')<span class="tag tag--grey">Hidden</span>@endif
            <a class="rows__view" href="{{ $row['url'] }}" target="_blank" aria-label="View {{ $row['title'] }}">View</a>
        @if ($inside)</summary><ul>@include('cms.tree', ['items' => $inside, 'tree' => $tree])</ul></details>@else</div>@endif
    </li>
@endforeach
