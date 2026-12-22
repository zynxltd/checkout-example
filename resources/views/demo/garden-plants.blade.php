{{-- /garden-plants: the category page, with links to each type of plant and questions under the products. Data: App\Cms\Listings::gardenPlants() --}}
@extends('demo.campaign-page')

@section('body_class', 'demo-listing demo-campaign demo-garden-plants')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/demo-garden-plants.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-garden-plants.css') }}">
@endpush

@section('below_products')
    @if ($landing['faqs'])
        <section class="gp-faq" aria-labelledby="gp-faq-title">
            <h2 class="gp-faq__title" id="gp-faq-title">Your garden plant questions</h2>
            <div class="gp-faq__list">
                @foreach ($landing['faqs'] as $faq)
                    <details class="gp-faq__item">
                        <summary>{{ $faq['question'] }}</summary>
                        <p>{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endif
@endsection
