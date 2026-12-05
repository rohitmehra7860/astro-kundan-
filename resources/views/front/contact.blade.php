@extends('layouts.front')
@section('content')
<section class="page-hero"><div class="container"><p class="eyebrow">A PRIVATE FIRST STEP</p><h1>Let’s start with your question.</h1><p>Tell us a little about what you would like to discuss. Share only what you feel comfortable sharing.</p></div></section>
<section class="section-pad contact-section"><div class="container contact-grid"><div class="contact-aside"><p class="eyebrow">HERE TO LISTEN</p><h2>A conversation can begin with one simple question.</h2><p>Choose a topic or tell us what is on your mind. We’ll use the contact details you provide to follow up about your enquiry.</p><div class="contact-promise"><span>✧</span><p><strong>Your enquiry stays personal.</strong><br>Please avoid including sensitive information in this form.</p></div></div><form class="contact-form" id="contact-form"><div class="form-row"><label for="name">Your name</label><input id="name" name="name" autocomplete="name" required maxlength="255" placeholder="Name"></div><div class="form-row"><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="255" placeholder="you@example.com"></div><div class="form-row"><label for="phone">Phone number <span>(optional)</span></label><input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="20" placeholder="Best number to reach you"></div><div class="form-row"><label for="subject">What would you like to discuss?</label><input id="subject" name="subject" maxlength="255" value="{{ request('service') }}" placeholder="For example, relationship guidance"></div><div class="form-row"><label for="message">Your message</label><textarea id="message" name="message" required maxlength="5000" rows="5" placeholder="Share a little about your question..."></textarea></div><input type="hidden" name="source" value="Website contact form"><button class="btn btn-plum btn-lg" type="submit">Send private enquiry <span>↗</span></button><p class="form-status" id="contact-status" role="status" aria-live="polite"></p><p class="form-fineprint">By sending this form, you’re asking Astro Kundan to contact you about your enquiry.</p></form></div></section>
@if(!empty($contactLocations))
<section class="section-pad locations-section">
    <div class="container">
        <div class="section-heading locations-heading">
            <div><p class="eyebrow">OUR LOCATIONS</p><h2>Visit us in Ludhiana</h2></div>
            <p class="section-intro">Find the location that works best for you. Call ahead if you would like to ask about a visit.</p>
        </div>
        <div class="location-grid">
            @foreach($contactLocations as $location)
                @if(is_array($location))
                    <article class="location-card">
                        <span class="location-mark" aria-hidden="true">✦</span>
                        <h3>{{ $location['name'] ?? 'Astro Kundan' }}</h3>
                        @if(!empty($location['address']))<p class="location-address">{{ $location['address'] }}</p>@endif
                        @foreach(($location['phones'] ?? []) as $phone)
                            @if(trim((string) $phone) !== '')
                                <a class="location-contact-link" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>
                            @endif
                        @endforeach
                        @foreach(($location['emails'] ?? []) as $email)
                            @if(trim((string) $email) !== '')<a class="location-contact-link" href="mailto:{{ $email }}">{{ $email }}</a>@endif
                        @endforeach
                        @if(!empty($location['map_url']) && in_array(strtolower((string) parse_url($location['map_url'], PHP_URL_SCHEME)), ['http', 'https'], true))
                            <a class="location-map-link" href="{{ $location['map_url'] }}" target="_blank" rel="noopener noreferrer">Open in Google Maps <span aria-hidden="true">↗</span></a>
                        @endif
                    </article>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif
@include('front.partials.faq', ['faqs' => $faqs ?? []])
@endsection
