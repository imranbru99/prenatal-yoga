@extends('layouts.app')

@section('title', 'Bloomcoil Prenatal Yoga')
@section('meta_description', 'Trimester-aware classes, private sessions, and partner breath workshops in Austin — mats, packs, and schedules run like a studio ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Bloomcoil<br>Prenatal Yoga</h1>
        <p>Trimester-aware classes, private sessions, and partner breath workshops in Austin — mats, packs, and schedules run like a studio ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a class pack</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View yoga offerings</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bloomcoil offers prenatal group classes, private prenatal sessions, partner breath workshops, restorative prenatal flows, postpartum gentle return classes, and studio rental for birth educators across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['group-prenatal-class','Group Classes','Trimester-aware prenatal group flows.','https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80'],
                ['private-prenatal-session','Private Sessions','One-to-one modifications that stick.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['partner-breath-workshop','Partner Workshops','Breath and comfort cues for labor.','https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin parents choose Bloomcoil</h2>
        <p class="lede">Instructors who modify for trimesters and heat — not one-size flows that ignore pregnancy.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Trimester-aware sequencing</h3>
                <p>Props and pace shift with how bodies feel week to week.</p>
            </div>
            <div class="panel">
                <h3>Partner-ready workshops</h3>
                <p>Breath and comfort drills partners can reuse during labor.</p>
            </div>
            <div class="panel">
                <h3>ERP-run studio</h3>
                <p>Class packs, mat inventory, and invoices stay visible for clients and front desk.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Bloomcoil ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>48</strong> Active students</div>
                    <div class="metric"><strong>$72k</strong> Pipeline</div>
                    <div class="metric"><strong>60</strong> Mat slots</div>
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
