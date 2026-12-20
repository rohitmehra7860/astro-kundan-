@extends('layouts.front')
@section('content')
<section class="page-hero"><div class="container"><p class="eyebrow">THE ASTROLOGER KUNDAN SWAMI BLOG</p><h1>Astrology Blog & Journal</h1><p>Read articles about astrology, relationships, compatibility, and common consultation questions.</p></div></section>
<section class="section-pad"><div class="container"><div class="journal-grid">@forelse($posts as $post)@include('front.partials.blog-card', ['post' => $post])@empty<div class="empty-state">New blog articles are on the way.</div>@endforelse</div></div></section>
@include('front.partials.faq', ['faqs' => $faqs ?? []])
@endsection
