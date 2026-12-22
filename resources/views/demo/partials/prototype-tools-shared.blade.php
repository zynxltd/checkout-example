{{-- Category menu: version 2 from GA4 (the default), or version 1 (App\Support\PhotoMenuV2) --}}
@php($menuV2 = \App\Support\PhotoMenu::isV2())
<section class="demo-controls demo-controls__section">
    <h3 class="demo-controls__heading">Menu</h3>
    <div class="demo-variant-toggle" role="group" aria-label="Menu version">
        @foreach (['v1' => 'V1', 'v2' => 'V2 (GA4)'] as $menuId => $menuName)
            <a class="demo-variant-toggle__btn{{ ($menuId === 'v2') === $menuV2 ? ' is-active' : '' }}" href="{{ request()->fullUrlWithQuery(['menu' => $menuId]) }}" @if (($menuId === 'v2') === $menuV2) aria-current="true" @endif style="text-align:center;text-decoration:none">{{ $menuName }}</a>
        @endforeach
    </div>
</section>
@include('demo.partials.drawer-width-control')
{{-- Change colours customiser hidden from prototype tools --}}
