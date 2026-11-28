@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulseforge offers open-play laser sessions, private arena buyouts, birthday packages, corporate team builds, league nights, and gear rental across metro Austin.</p>
        <div class="grid-3">
            @foreach([
                ['open-play-session','Open Play Session','https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1600&q=80'],
                ['private-arena-buyout','Private Arena Buyout','https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1600&q=80'],
                ['birthday-package','Birthday Package','https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-team-build','Corporate Team Build','https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?auto=format&fit=crop&w=1600&q=80'],
                ['league-night','League Night','https://images.unsplash.com/photo-1538481199705-c710c4ea71b8?auto=format&fit=crop&w=1600&q=80'],
                ['gear-rental-add-on','Gear Rental Add-On','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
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
