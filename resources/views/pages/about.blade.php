@extends('layouts.app')

@section('title', 'About | '.config('brand.name'))

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="section-kicker">About</div>
        <h2>Charge first. Shortcuts never.</h2>
        <p class="lead">Voltara Chargeworks is an Austin EV installer that treats Level 2 charging like permanent electrical infrastructure—because it is.</p>
    </div>
</section>
<section class="section" style="padding-top:1rem">
    <div class="container grid-2">
        <div class="article-body">
            <p>We built Voltara for drivers who want overnight range that survives Texas heat, City of Austin inspections, and real garage constraints—not weekend kits that trip breakers the first week.</p>
            <p>Every project includes a site survey, load calculation, permit-ready drawings when needed, clean conduit, and a commissioning walkthrough. The ERP behind the scenes tracks EVSE inventory, crew schedules, and invoices so your timeline stays honest.</p>
            <p><strong>Service area:</strong> Austin metro, Round Rock, Cedar Park, Pflugerville, Georgetown, Kyle, and nearby Central Texas communities.</p>
        </div>
        <img src="{{ config('brand.images.about') }}" alt="About Voltara Chargeworks" style="border-radius:1rem">
    </div>
</section>
@endsection
