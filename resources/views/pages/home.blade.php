@extends('layouts.app')

@section('title', 'Landlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Landlog</h1>
        <p>Landlog tracks a page, the offer, the visits, and the signups.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Pages</a>
        </div>
        <ul><li><strong>Page</strong> — stored on each Landing Page Tracker record.</li><li><strong>Offer</strong> — stored on each Landing Page Tracker record.</li><li><strong>Visits</strong> — stored on each Landing Page Tracker record.</li><li><strong>Signups</strong> — stored on each Landing Page Tracker record.</li></ul>
    </div>
</section>
@endsection
