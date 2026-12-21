@php
    use App\Support\PlantFinderCatalog;
@endphp

<div class="yg-pf-results-bar">
    <div class="yg-pf-results-bar__summary">
        <p class="yg-pf-match-summary" role="status">
            <strong>{{ $plants->total() }}</strong>
            {{ Str::plural('plant', $plants->total()) }} {{ $hasFilters ? 'matching your filters' : 'to explore' }}
        </p>
        @if ($hasFilters)
            <a class="yg-pf-results-bar__clear" href="{{ route('demo.plant-finder') }}">Clear all filters</a>
        @endif
    </div>

    <div class="yg-pf-results-bar__actions">
        <button
            type="button"
            class="yg-pf-results-bar__filter"
            data-filter-open
            aria-controls="filter-drawer"
            aria-expanded="false"
        >
            <svg width="20" height="20" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M3 7h3m6 0h9M3 17h9m6 0h3"/><circle cx="9" cy="7" r="3"/><circle cx="15" cy="17" r="3"/>
            </svg>
            All filters{{ $chips ? " (".count($chips).")" : "" }}
        </button>

        <label class="yg-pf-results-bar__sort">
            <span class="visually-hidden">Sort listing</span>
            <select name="sort" data-finder-sort aria-label="Sort plants">
                @foreach (PlantFinderCatalog::sorts() as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? PlantFinderCatalog::defaultSort()) === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <span class="yg-pf-results-bar__chevron" aria-hidden="true">▾</span>
        </label>
    </div>
</div>
