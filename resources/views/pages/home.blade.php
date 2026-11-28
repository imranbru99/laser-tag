@extends('layouts.app')

@section('title', 'Pulseforge Laser Arena')
@section('meta_description', 'Austin laser tag with multi-level arenas, birthday blocks, and league scoring — packs, parties, and invoices tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pulseforge<br>Laser Arena</h1>
        <p>Austin laser tag with multi-level arenas, birthday blocks, and league scoring — packs, parties, and invoices tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an arena session</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse arena packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulseforge offers open-play laser sessions, private arena buyouts, birthday packages, corporate team builds, league nights, and gear rental across metro Austin.</p>
        <div class="grid-3">
            @foreach([
                ['open-play-session','Open Play Session','Timed arenas with scored packs.','https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1600&q=80'],
                ['birthday-package','Birthday Package','Room + arena games in one booking.','https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1600&q=80'],
                ['league-night','League Night','Ranked matches and season dues.','https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin plays Pulseforge</h2>
        <p class="lede">An arena that treats pack batteries, party rooms, and league standings as one ops system — not a sticky note at the desk.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Arenas with clear capacity</h3>
                <p>Session windows publish player caps before you arrive.</p>
            </div>
            <div class="panel">
                <h3>Parties without chaos</h3>
                <p>Room holds, cake tables, and pack counts share one booking.</p>
            </div>
            <div class="panel">
                <h3>ERP-run leagues</h3>
                <p>Scores, invoices, and gear checks live on the same board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pulseforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Sessions week</div>
                    <div class="metric"><strong>$48k</strong> Party pipeline</div>
                    <div class="metric"><strong>22</strong> League teams</div>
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
