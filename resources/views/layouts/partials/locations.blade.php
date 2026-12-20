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
                        <span class="location-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/>
                            </svg>
                        </span>
                        <h3>{{ $location['name'] ?? 'Astrologer Kundan Swami' }}</h3>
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
