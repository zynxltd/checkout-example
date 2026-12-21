@if ($plants->isEmpty())
    @include('demo.plant-finder.partials.results-toolbar')

    <div class="yg-pf-empty">
        <h2>No plants match those filters</h2>
        <p>Try removing a characteristic or clearing one of the time or category filters.</p>
        <a class="yg-pf-empty__btn" href="{{ route('demo.plant-finder') }}">Clear all filters</a>
    </div>
@else
    @include('demo.plant-finder.partials.results-toolbar')

    <div class="cl cl--category yg-pf-products">
        <div class="cl-grid yg-pf-grid">
            @foreach ($plants as $plant)
                @include('demo.partials.product-card', [
                    'p' => \App\Cms\Products::card($plant->product, $loop->index),
                    'early' => $loop->index < 4,
                    'hideBadges' => true,
                ])
            @endforeach
        </div>
    </div>

    @if ($plants->hasPages())
        <nav class="finder-pagination yg-pf-pagination" aria-label="Plant finder pages">
            {{ $plants->links('vendor.pagination.plant-finder') }}
        </nav>
    @endif
@endif
