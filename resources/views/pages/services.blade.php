@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bloomcoil offers prenatal group classes, private prenatal sessions, partner breath workshops, restorative prenatal flows, postpartum gentle return classes, and studio rental for birth educators across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['group-prenatal-class','Group Prenatal Class','https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80'],
                ['private-prenatal-session','Private Prenatal Session','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['partner-breath-workshop','Partner Breath Workshop','https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=80'],
                ['restorative-prenatal','Restorative Prenatal Flow','https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=1600&q=80'],
                ['gentle-return-class','Gentle Postpartum Return','https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?auto=format&fit=crop&w=1600&q=80'],
                ['studio-rental','Studio Rental for Educators','https://images.unsplash.com/photo-1545205597-3d9d02c29597?auto=format&fit=crop&w=1600&q=80'],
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
