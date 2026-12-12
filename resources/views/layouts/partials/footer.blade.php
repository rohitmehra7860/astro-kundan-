<footer class="site-footer">
    <div class="container">
        <div class="footer-main">
            <div>
                <a class="brand brand-light" href="{{ route('home') }}"><img class="brand-logo footer-brand-logo" src="{{ $footerLogoUrl }}" alt="{{ $siteName }}"></a>
                <p class="footer-note">A thoughtful space to explore your questions and find a little more clarity.</p>
                @if(!empty($socialLinks))
                    <p class="social-follow-label">Follow {{ \App\Models\Setting::get('site_name', 'Astro Kundan') }}</p>
                    @include('layouts.partials.social-links', ['className' => 'social-links footer-socials'])
                @endif
            </div>
            <div>
                <h3>Explore</h3>
                <a href="{{ route('pages.show', ['slug' => 'about']) }}">About</a>
                <a href="{{ route('services.index') }}">Services</a>
                <a href="{{ route('pages.show', ['slug' => 'blog']) }}">Blog</a>
                <a href="{{ route('pages.show', ['slug' => 'privacy-policy']) }}">Privacy Policy</a>
            </div>
            <div>
                <h3>Get in touch</h3>
                <p>Have a question? Start with a private enquiry.</p>
                <a class="footer-link" href="{{ route('pages.show', ['slug' => 'contact']) }}">Contact Astro Kundan ↗</a>
                @if(!empty($contactLocations))
                    <div class="footer-location-list">
                        <h3>Our locations</h3>
                        @foreach($contactLocations as $location)
                            @if(is_array($location))
                                <div class="footer-location-item">
                                    <h4>{{ $location['name'] ?? 'Astro Kundan' }}</h4>
                                    @if(!empty($location['address']))<p>{{ $location['address'] }}</p>@endif
                                    @foreach(($location['phones'] ?? []) as $phone)
                                        @if(trim((string) $phone) !== '')<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>@endif
                                    @endforeach
                                    @if(!empty($location['map_url']) && in_array(strtolower((string) parse_url($location['map_url'], PHP_URL_SCHEME)), ['http', 'https'], true))
                                        <a class="footer-link" href="{{ $location['map_url'] }}" target="_blank" rel="noopener noreferrer">Map &amp; directions ↗</a>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        <div class="footer-bottom">
            <span class="copyright-text">{{ strtr(\App\Models\Setting::get('footer_text') ?: '© {year} {site_name}. All rights reserved.', ['{year}' => date('Y'), '{site_name}' => $siteName]) }}</span>
            <span>Astrology guidance is for reflection and does not guarantee outcomes.</span>
        </div>
    </div>
</footer>
