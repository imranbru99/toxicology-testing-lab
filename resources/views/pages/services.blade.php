@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearaxis runs workplace urine screens, oral-fluid programs, confirmatory LC-MS testing, chain-of-custody collections, MRO result reviews, and random-pool scheduling across the Phoenix East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['workplace-urine-screen','Workplace Urine Screen','https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1600&q=80'],
                ['oral-fluid-program','Oral-Fluid Program','https://images.unsplash.com/photo-1466637574441-749b8f19452f?auto=format&fit=crop&w=1600&q=80'],
                ['confirmatory-lcms','Confirmatory LC-MS','https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=1600&q=80'],
                ['chain-of-custody-collection','Chain-of-Custody Collection','https://images.unsplash.com/photo-1467043237213-65f2da53396f?auto=format&fit=crop&w=1600&q=80'],
                ['mro-result-review','MRO Result Review','https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?auto=format&fit=crop&w=1600&q=80'],
                ['random-pool-scheduling','Random-Pool Scheduling','https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
