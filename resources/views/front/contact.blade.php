@extends('layouts.front')
@section('content')
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">A PRIVATE FIRST STEP</p>
        <h1>Let’s start with your question.</h1>
        <p>Tell us a little about what you would like to discuss. Share only what you feel comfortable sharing.</p>
    </div>
</section>
<section class="section-pad contact-section">
    <div class="container contact-grid">
        <div class="contact-aside">
            <p class="eyebrow">HERE TO LISTEN</p>
            <h2>A conversation can begin with one simple question.</h2>
            <p>Choose a topic or tell us what is on your mind. We’ll use the contact details you provide to follow up about your enquiry.</p>
            <div class="contact-promise">
                <span>✧</span>
                <p><strong>Your enquiry stays personal.</strong><br>Please avoid including sensitive information in this form.</p>
            </div>
        </div>
        @include('layouts.partials.contact-form')
    </div>
</section>
@include('layouts.partials.locations')
@include('front.partials.faq', ['faqs' => $faqs ?? []])
@endsection
