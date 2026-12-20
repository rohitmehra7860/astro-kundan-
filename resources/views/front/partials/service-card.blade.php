@php
    $image = $service->displayImageUrl();
    $imageAlt = $service->hasAvailableFeaturedImage() ? $service->featuredImage?->alt_text : 'Illustration for '.$service->title;
@endphp
<article class="service-card"><a class="service-image" href="{{ route('services.show', $service->slug) }}">@if($image)<img src="{{ $image }}" alt="{{ $imageAlt ?: 'Illustration for '.$service->title }}" loading="lazy">@else<div class="service-image-fallback">✦</div>@endif</a><div class="service-card-body"><p class="eyebrow">PERSONAL CONSULTATION</p><h3><a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a></h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($service->description), 115) }}</p><a class="text-link" href="{{ route('services.show', $service->slug) }}">Explore service <span aria-hidden="true">→</span></a></div></article>
