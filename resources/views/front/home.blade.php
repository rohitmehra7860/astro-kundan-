@extends('layouts.front')
@section('content')
<section class="hero"><div class="container hero-grid"><div class="hero-copy"><p class="eyebrow"><span class="eyebrow-star">✦</span> ASTROLOGY GUIDANCE IN LUDHIANA</p><h1>Astrologer in Ludhiana for <em>love, marriage</em> & life.</h1><p class="hero-lede">Ask about love or marriage problems, kundli matching, vashikaran concerns, or worries about black magic and negative energy. Astrologer Kundan Swami offers personal consultations in Ludhiana, with no guaranteed outcomes.</p><div class="hero-actions"><a class="btn btn-plum btn-lg" href="{{ route('pages.show', ['slug' => 'contact']) }}">Book a private consultation <span aria-hidden="true">↗</span></a><a class="quiet-link" href="{{ route('services.index') }}">Explore services <span aria-hidden="true">→</span></a></div><div class="hero-note"><span class="note-mark">✧</span><span>Personal conversations, approached with care and discretion.</span></div></div><div class="hero-visual"><div class="hero-image-frame"><img src="{{ asset('images/astrologer-hero.jpg') }}" alt="Astrologer Kundan Swami, ready to listen and offer guidance"><div class="hero-image-caption"><span class="caption-spark">✦</span><span><strong>Astrologer Kundan Swami</strong><small>Here to listen, guide and support</small></span></div></div><span class="hero-orbit orbit-one"></span><span class="hero-orbit orbit-two"></span><span class="hero-star star-one">✧</span><span class="hero-star star-two">✦</span></div></div></section>
<section class="trust-strip"><div class="container trust-items"><span><b>✦</b> A private, personal conversation</span><span><b>✦</b> Guidance shaped around your questions</span><span><b>✦</b> Respect for your choices</span></div></section>
<section class="topic-explore-section" aria-label="Popular consultation topics"><div class="container"><div class="popular-topics"><span>Explore:</span><a href="{{ route('services.show', 'love-relationship-guidance') }}">Love problems</a><a href="{{ route('services.show', 'marriage-compatibility') }}">Marriage problems</a><a href="{{ route('services.show', 'vashikaran-guidance') }}">Vashikaran concerns</a><a href="{{ route('services.show', 'negative-energy-guidance') }}">Black magic concerns</a><a href="{{ route('services.show', 'kundli-matching') }}">Kundli matching</a></div></div></section>
<section class="section-pad services-section"><div class="container"><div class="section-heading"><div><p class="eyebrow">HOW CAN I HELP?</p><h2>Guidance for what’s on your mind</h2></div><a class="text-link heading-link" href="{{ route('services.index') }}">View all services <span>→</span></a></div><div class="service-grid">@forelse($services as $service)@include('front.partials.service-card', ['service' => $service])@empty<div class="empty-state">Our service details are being prepared. <a href="{{ route('pages.show', ['slug' => 'contact']) }}">Contact us with your question.</a></div>@endforelse</div></div></section>
<section class="section-pad approach-section"><div class="container"><div class="section-heading approach-heading"><div><p class="eyebrow">OUR APPROACH</p><h2>A conversation shaped around you</h2></div><p class="section-intro">Traditional astrology can offer a perspective for reflection. You decide what you want to discuss and what feels right for you.</p></div><div class="approach-grid"><article class="approach-card"><span class="approach-number">01</span><h3>Start with what matters</h3><p>Bring the question or concern you would like to explore, at a pace that feels comfortable.</p></article><article class="approach-card"><span class="approach-number">02</span><h3>Explore a perspective</h3><p>Discuss your question through a traditional astrology lens, with room for practical reflection.</p></article><article class="approach-card"><span class="approach-number">03</span><h3>Your choices stay yours</h3><p>Use the conversation to reflect. No reading can guarantee a particular outcome or make decisions for you.</p></article></div></div></section>
<section class="about-band"><div class="container about-grid"><div class="about-symbol">✦<span>☾</span></div><div><p class="eyebrow">A WELCOMING SPACE</p><h2>Your questions deserve a thoughtful conversation.</h2><p>Astrologer Kundan Swami offers one-to-one astrology consultations for people navigating love, marriage, compatibility and other turning points in life. Bring the questions you feel ready to share.</p><a class="text-link" href="{{ route('pages.show', ['slug' => 'about']) }}">Get to know Astrologer Kundan Swami <span>→</span></a></div></div></section>
<section class="section-pad process-section"><div class="container"><div class="center-heading"><p class="eyebrow">A SIMPLE FIRST STEP</p><h2>Begin with a conversation</h2><p class="section-intro">You set the pace. Start with a question, and decide what feels right from there.</p></div><div class="process-grid"><article><span>01</span><h3>Choose a topic</h3><p>Explore the service closest to the question on your mind.</p></article><article><span>02</span><h3>Send an enquiry</h3><p>Share a short note and the best way to reach you.</p></article><article><span>03</span><h3>Talk it through</h3><p>Discuss your questions in a personal consultation.</p></article></div></div></section>
<section class="section-pad prepare-section"><div class="container prepare-grid"><div class="prepare-copy"><p class="eyebrow">BEFORE YOU REACH OUT</p><h2>A little preparation can help</h2><p>You don’t need special astrology knowledge or all the answers. A question you want to explore is enough to begin. You can also enquire first if you’d like to ask about the consultation.</p><a class="btn btn-plum" href="{{ route('pages.show', ['slug' => 'contact']) }}">Ask a question <span aria-hidden="true">↗</span></a></div><ol class="prepare-list"><li><span>01</span><div><h3>Choose a topic</h3><p>Think about the main question you want to discuss.</p></div></li><li><span>02</span><div><h3>Share what feels comfortable</h3><p>Only include personal details you are ready to share.</p></div></li><li><span>03</span><div><h3>Bring follow-up questions</h3><p>Jot down anything else you would like to ask.</p></div></li></ol></div></section>
@include('front.partials.faq', ['faqs' => $faqs])
@if($homepageGallery->isNotEmpty())
<section class="section-pad homepage-gallery" aria-labelledby="homepage-gallery-title">
    <div class="container">
        <div class="section-heading"><div><p class="eyebrow">OUR GALLERY</p><h2 id="homepage-gallery-title">Gallery</h2></div></div>
        <div class="homepage-gallery-grid">
            @foreach($homepageGallery as $image)
                <figure>
                    <a href="{{ $image['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="View image: {{ $image['alt'] }}">
                        <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" loading="lazy">
                    </a>
                    @if($image['caption'] !== '')<figcaption>{{ $image['caption'] }}</figcaption>@endif
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif
@if($posts->isNotEmpty())<section class="section-pad journal-section"><div class="container"><div class="section-heading"><div><p class="eyebrow">FROM THE BLOG</p><h2>Thoughts & guidance</h2></div><a class="text-link heading-link" href="{{ route('pages.show', ['slug' => 'blog']) }}">View all articles <span>→</span></a></div><div class="journal-grid">@foreach($posts as $post)@include('front.partials.blog-card', ['post' => $post])@endforeach</div></div></section>@endif
@include('layouts.partials.locations')
<section class="section-pad contact-section home-contact-section">
    <div class="container contact-grid">
        <div class="contact-aside">
            <p class="eyebrow">SEND AN ENQUIRY</p>
            <h2>Tell us what’s on your mind.</h2>
            <p>Share a few details about your question. Astrologer Kundan Swami can follow up using the contact details you provide.</p>
            <div class="contact-promise">
                <span>✧</span>
                <p><strong>Share only what feels comfortable.</strong><br>You can start with one simple question.</p>
            </div>
        </div>
        @include('layouts.partials.contact-form')
    </div>
</section>
<section class="final-cta"><div class="container final-cta-inner"><div><p class="eyebrow">WHEN YOU’RE READY</p><h2>Let’s talk about what’s on your mind.</h2><p>A private enquiry is a simple place to begin.</p></div><a class="btn btn-light btn-lg" href="{{ route('pages.show', ['slug' => 'contact']) }}">Get in touch <span>↗</span></a></div></section>
@endsection
