{{-- The live site's size guide for young plants --}}
@php
    $sizes = [
        ['Pro Plug', 'small_plugs', '4-6cm', 'Easy', 'Yes'], ['Pro+ Plug', 'medium_plugs', '5-7cm', 'Easy', 'Yes'], ['Plugs', 'plugs', '8-12cm', 'Easy', 'Yes'],
        ['Jumbo Plugs', 'plugs', '10-20cm', 'Easy', 'Yes'], ['Garden Ready', 'garden_ready', '14-20cm', 'Easiest', 'Not Necessary'],
    ];
@endphp
<dialog class="demo-size-guide" id="size-guide-dialog" aria-labelledby="size-guide-title" onclick="if (event.target === this) this.close()">
    <div class="demo-size-guide__in">
        <form method="dialog"><button type="submit" aria-label="Close size guide">×</button></form>
        <h2 id="size-guide-title">Size guide</h2>
        <ul>
            @foreach ($sizes as [$size, $photo, $height, $ease, $growOn])
                <li>
                    <h3>{{ $size }}</h3>
                    <img src="https://www.yougarden.com/csp/yougdn/web/images/product/GD/{{ $photo }}.jpg" alt="" width="300" height="300" loading="lazy">
                    <dl>
                        <div><dt>Height</dt><dd>{{ $height }}</dd></div>
                        <div><dt>Ease</dt><dd>{{ $ease }}</dd></div>
                        <div><dt>Grow on?</dt><dd>{{ $growOn }}</dd></div>
                    </dl>
                </li>
            @endforeach
        </ul>
    </div>
</dialog>
