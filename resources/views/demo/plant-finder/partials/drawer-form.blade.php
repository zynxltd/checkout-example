<form method="GET" action="{{ url()->current() }}" data-finder-form class="finder-form">
    <section class="drawer-filter-section">
        <h3 class="drawer-section-title">When and what to grow</h3>

        <div class="yg-pf-filter-grid">
            @foreach ([
                ['name' => 'planting_time', 'label' => 'Planting time', 'options' => $planting_times],
                ['name' => 'flowering_time', 'label' => 'Flowering time', 'options' => $flowering_times],
                ['name' => 'fruiting_time', 'label' => 'Fruiting time', 'options' => $fruiting_times],
                ['name' => 'category', 'label' => 'Category', 'options' => $categories],
            ] as $field)
                <div class="yg-pf-filter-field">
                    <div class="pf-field-head">
                        <label class="yg-pf-filter-label" for="pf-{{ $field['name'] }}">{{ $field['label'] }}</label>
                        <button type="button" data-clear-field="{{ $field['name'] }}" aria-label="Clear {{ $field['label'] }}" @if (empty($filters[$field['name']])) hidden @endif>Clear</button>
                    </div>
                    <span class="yg-pf-filter-select-wrap">
                        <select id="pf-{{ $field['name'] }}" name="{{ $field['name'] }}" aria-label="{{ $field['label'] }}">
                            <option value="">{{ $field['name'] === 'category' ? 'All categories' : 'Any month' }}</option>
                            @foreach ($field['options'] as $value => $label)
                                <option value="{{ $value }}" @selected(($filters[$field['name']] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <span class="select-chevron" aria-hidden="true">▾</span>
                    </span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="drawer-filter-section drawer-filter-section--characteristics">
        <h3 class="drawer-section-title">What matters to you?</h3>
        <p class="drawer-description">
            Choose any combination. Each plant will match everything you select.
        </p>

        @foreach ($groups as $group)
            <div class="characteristic-grid yg-pf-characteristics">
                @foreach ($group['options'] as $option)
                    @php
                        $selectedValues = $filters[$group['key']] ?? [];
                        $isSelected = in_array($option['value'], $selectedValues, true);
                    @endphp

                    <label class="characteristic {{ $isSelected ? 'is-selected' : '' }}">
                        <input type="checkbox" name="features[]" value="{{ $option['value'] }}" @checked($isSelected)>
                        <span class="characteristic-icon">
                            <img src="{{ asset('images/finder/'.$option['icon']) }}" alt="" width="36" height="36">
                        </span>
                        <span class="characteristic-name">{{ $option['label'] }}</span>
                        <span class="characteristic-check" aria-hidden="true"></span>
                    </label>
                @endforeach
            </div>
        @endforeach
    </section>
    <noscript><button type="submit">Show matching plants</button></noscript>
</form>
