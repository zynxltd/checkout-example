{{-- Reviews (pages that pass $feefo), then the yougarden.com footer --}}
@if (! empty($feefo))
    @include('demo.partials.pdp-reviews-footer', ['product' => ['feefo' => $feefo, 'footer' => null]])
@endif
@include('demo.partials.live-footer')
