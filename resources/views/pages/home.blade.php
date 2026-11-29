@extends('layouts.app')

@section('title', 'Clearaxis Toxicology Lab')
@section('meta_description', 'Phoenix workplace toxicology with chain-of-custody collections, confirmatory LC-MS, and MRO review windows — so every program file has an accountable result path.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearaxis<br>Toxicology Lab</h1>
        <p>Phoenix workplace toxicology with chain-of-custody collections, confirmatory LC-MS, and MRO review windows — so every program file has an accountable result path.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a collection</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse toxicology services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearaxis runs workplace urine screens, oral-fluid programs, confirmatory LC-MS testing, chain-of-custody collections, MRO result reviews, and random-pool scheduling across the Phoenix East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['workplace-urine-screen','Workplace Urine Screen','Screens with chain-of-custody forms.','https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1600&q=80'],
                ['confirmatory-lcms','Confirmatory LC-MS','Confirmation after non-negative screens.','https://images.unsplash.com/photo-1466637574441-749b8f19452f?auto=format&fit=crop&w=1600&q=80'],
                ['mro-result-review','MRO Result Review','Final-result pathways employers can plan around.','https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why East Valley employers choose Clearaxis</h2>
        <p class="lede">A toxicology testing lab that treats custody forms, screeners, and confirmatory runs as one board — not a paper trail that breaks between sites.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Custody boards that stick</h3>
                <p>Chain forms live on the case with collector notes.</p>
            </div>
            <div class="panel">
                <h3>Confirmatory kits tracked</h3>
                <p>LC-MS reagents and run ETAs share one file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run tox ops</h3>
                <p>Employers, inventory, invoices, and MRO slots stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearaxis ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>94</strong> Collections this week</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>21</strong> Open confirmatories</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
