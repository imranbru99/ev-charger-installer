@extends('layouts.app')

@section('title', config('brand.name').' | Level 2 EV Charger Installs Austin')
@section('meta_description', 'Voltara Chargeworks installs Level 2 home and fleet EV chargers across Austin, TX—load calculations, permits, and inspection-ready commissioning.')

@section('content')
<section class="hero">
    <div class="hero-media" style="background-image:url('{{ config('brand.images.hero') }}')"></div>
    <div class="container hero-content fade-up">
        <div class="section-kicker" style="color:var(--accent)">Austin EV charging</div>
        <h1>Voltara Chargeworks</h1>
        <p>{{ config('brand.tagline') }} Clean conduit, right-sized panels, and commissioning you can trust.</p>
        <div class="hero-actions">
            <a class="btn btn-accent" href="{{ route('contact') }}">Book a site survey</a>
            <a class="btn btn-ghost" style="color:#fff;border-color:rgba(255,255,255,.45)" href="{{ route('services.index') }}">Explore services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-kicker">What we install</div>
        <h2>Chargers that wake up ready—not half-full.</h2>
        <p class="lead">From single-family Level 2 walls to multifamily bays and panel upgrades, Voltara designs for how you drive—not just how the EVSE looks on a product page.</p>
        <div class="grid-3">
            @foreach($services as $service)
                <article class="service-card">
                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}">
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->summary }}</p>
                    @if($service->starting_price)
                        <div class="price">From ${{ number_format($service->starting_price, 0) }}</div>
                    @endif
                    <a href="{{ route('services.show', $service) }}">View details →</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container grid-2">
        <div>
            <div class="section-kicker">About Voltara</div>
            <h2>An Austin crew obsessed with first-pass inspections.</h2>
            <p class="lead">We started Voltara after too many “charger installs” skipped load math and failed City of Austin inspections. Our electricians document capacity, pull clean permits, and commission every app before we leave.</p>
            <a class="btn btn-primary" href="{{ route('about') }}">Our story</a>
        </div>
        <div>
            <img src="{{ config('brand.images.about') }}" alt="Voltara EV charger installation" style="border-radius:1rem; box-shadow:0 20px 50px rgba(11,28,31,.15)">
        </div>
    </div>
</section>

<section class="section" style="background:var(--mist)">
    <div class="container">
        <div class="panel fade-up">
            <div class="section-kicker" style="color:var(--accent)">Ops preview</div>
            <h2 style="color:#fff;margin:0">ERP dashboard for EV install crews</h2>
            <p style="max-width:50ch;opacity:.9">Jobs, EVSE inventory, invoices, and AI assistants live in one admin—so site surveys become scheduled installs without spreadsheet chaos.</p>
            <div class="stats">
                <div class="stat"><strong>3–6h</strong><span>typical L2 install</span></div>
                <div class="stat"><strong>3-yr</strong><span>workmanship warranty</span></div>
                <div class="stat"><strong>ATX</strong><span>Austin metro focus</span></div>
            </div>
            <img src="{{ config('brand.images.dashboard') }}" alt="Voltara EV charging project visual">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-kicker">From the journal</div>
        <h2>Charging tips & install notes</h2>
        <div class="grid-3" style="margin-top:1.5rem">
            @foreach($posts as $post)
                <article>
                    <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" style="height:180px;width:100%;object-fit:cover;border-radius:.75rem">
                    <h3 style="font-family:var(--font-display);font-size:1.45rem;margin:1rem 0 .4rem">{{ $post->title }}</h3>
                    <p style="color:rgba(11,28,31,.7)">{{ $post->excerpt }}</p>
                    <a href="{{ route('blog.show', $post) }}">Read →</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container" style="text-align:center">
        <h2>Ready for overnight full packs?</h2>
        <p class="lead" style="margin-inline:auto">Tell us your vehicle and panel age—we’ll map a Level 2 plan, permit path, and timeline.</p>
        <a class="btn btn-primary" href="{{ route('contact') }}">Request free estimate</a>
    </div>
</section>
@endsection
