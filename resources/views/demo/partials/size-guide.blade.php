{{-- The live site's size guide for young plants. Heights drawn to the same scale as each other --}}
@php
    $sizes = [
        ['Pro Plug', 'small_plugs', '4-6cm', 'Easy', 'Yes'], ['Pro+ Plug', 'medium_plugs', '5-7cm', 'Easy', 'Yes'], ['Plugs', 'plugs', '8-12cm', 'Easy', 'Yes'],
        ['Jumbo Plugs', 'plugs', '10-20cm', 'Easy', 'Yes'], ['Garden Ready', 'garden_ready', '14-20cm', 'Easiest', 'Not Necessary'],
    ];
@endphp
<dialog class="demo-size-guide" id="size-guide-dialog" aria-labelledby="size-guide-title" onclick="if (event.target === this) this.close()">
    <div class="demo-size-guide__in">
        <header>
            <h2 id="size-guide-title">Size guide</h2>
            <p>How tall each size is when it reaches you, smallest first.</p>
            <form method="dialog"><button type="submit" aria-label="Close size guide"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 5l14 14M19 5 5 19"/></svg></button></form>
        </header>
        <ul>
            @foreach ($sizes as [$size, $photo, $height, $ease, $growOn])
                <li>
                    <img src="https://www.yougarden.com/csp/yougdn/web/images/product/GD/{{ $photo }}.jpg" alt="" width="300" height="300" loading="lazy">
                    <h3>{{ $size }}</h3>
                    <p class="demo-size-guide__height"><span class="visually-hidden">Height </span>{{ $height }}</p>
                    <p class="demo-size-guide__bar" style="--tall: {{ (int) substr(strrchr($height, '-'), 1) * 5 }}%" aria-hidden="true"></p>
                    <dl>
                        <div><dt>Ease</dt><dd>{{ $ease }}</dd></div>
                        <div><dt>Grow on first?</dt><dd>{{ $growOn }}</dd></div>
                    </dl>
                </li>
            @endforeach
        </ul>
    </div>
</dialog>
