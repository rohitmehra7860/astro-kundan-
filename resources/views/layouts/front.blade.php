<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head')
</head>
<body>
    @include('layouts.partials.body-scripts')
    @php
        $storedSocialLinks = \App\Models\Setting::get('social_links', '[]');
        $socialLinks = is_array($storedSocialLinks) ? $storedSocialLinks : json_decode((string) $storedSocialLinks, true);
        $socialLinks = is_array($socialLinks) ? $socialLinks : [];

        if (empty($socialLinks)) {
            foreach ([
                'facebook' => 'social_facebook',
                'instagram' => 'social_instagram',
                'twitter' => 'social_twitter',
                'linkedin' => 'social_linkedin',
                'youtube' => 'social_youtube',
            ] as $platform => $settingKey) {
                $url = \App\Models\Setting::get($settingKey, '');
                if (is_string($url) && trim($url) !== '') {
                    $socialLinks[] = ['platform' => $platform, 'url' => trim($url)];
                }
            }
        }

        $socialLabels = [
            'facebook' => 'Facebook', 'instagram' => 'Instagram', 'twitter' => 'X / Twitter',
            'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'tiktok' => 'TikTok',
            'github' => 'GitHub', 'pinterest' => 'Pinterest',
        ];
        $socialLinks = array_values(array_filter(array_map(function ($profile) use ($socialLabels) {
            if (!is_array($profile)) {
                return null;
            }

            $url = trim((string) ($profile['url'] ?? ''));
            $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
            if (!filter_var($url, FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true)) {
                return null;
            }

            $platform = strtolower(trim((string) ($profile['platform'] ?? 'other')));
            $platform = preg_replace('/[^a-z0-9_-]/', '', $platform) ?: 'other';
            $label = $platform === 'other'
                ? (trim((string) ($profile['custom_platform'] ?? 'Social')) ?: 'Social')
                : ($socialLabels[$platform] ?? ucfirst($platform));

            return [...$profile, 'platform' => $platform, 'label' => $label, 'url' => $url];
        }, $socialLinks)));

        $socialIconIds = collect($socialLinks)->pluck('icon_id')->filter()->unique()->values();
        $socialIconUrls = $socialIconIds->isEmpty()
            ? []
            : \App\Models\MediaUpload::whereIn('id', $socialIconIds)->get()
                ->mapWithKeys(fn ($media) => [$media->id => $media->getFirstMediaUrl('gallery')])->all();

        $storedContactLocations = \App\Models\Setting::get('contact_locations', '[]');
        $contactLocations = is_array($storedContactLocations)
            ? $storedContactLocations
            : json_decode((string) $storedContactLocations, true);
        $contactLocations = is_array($contactLocations) ? $contactLocations : [];

        $siteName = \App\Models\Setting::get('site_name', 'Astrologer Kundan Swami');
        if (blank($siteName) || trim((string) $siteName) === 'Astro Kundan') {
            $siteName = 'Astrologer Kundan Swami';
        }
        $headerLogoMedia = \App\Models\Setting::get('light_logo_id')
            ? \App\Models\MediaUpload::find(\App\Models\Setting::get('light_logo_id'))
            : null;
        $footerLogoMedia = \App\Models\Setting::get('dark_logo_id')
            ? \App\Models\MediaUpload::find(\App\Models\Setting::get('dark_logo_id'))
            : null;
        if (in_array(strtolower(trim((string) $headerLogoMedia?->title)), ['astro kundan', 'astro kundan logo'], true)) {
            $headerLogoMedia = null;
        }
        if (in_array(strtolower(trim((string) $footerLogoMedia?->title)), ['astro kundan', 'astro kundan logo'], true)) {
            $footerLogoMedia = null;
        }
        $headerLogoUrl = $headerLogoMedia?->getFirstMediaUrl('gallery')
            ?: asset('images/astro-kundan-logo.svg');
        $footerLogoUrl = $footerLogoMedia?->getFirstMediaUrl('gallery')
            ?: asset('images/astro-kundan-logo-light.svg');
    @endphp
    <div class="topbar"><div class="container topbar-inner {{ !empty($socialLinks) ? 'has-socials' : '' }}"><span class="topbar-note">Personal astrology guidance, with care and discretion</span><div class="topbar-tools">@include('layouts.partials.social-links', ['className' => 'social-links topbar-socials'])<a class="topbar-cta" href="{{ route('pages.show', ['slug' => 'contact']) }}">Start a conversation <span aria-hidden="true">↗</span></a></div></div></div>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg container" aria-label="Main navigation">
            <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ $headerLogoUrl }}" alt="{{ $siteName }}"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li><a class="nav-link" href="{{ route('home') }}">Home</a></li><li><a class="nav-link" href="{{ route('pages.show', ['slug' => 'about']) }}">About</a></li>
                <li><a class="nav-link" href="{{ route('services.index') }}">Services</a></li><li><a class="nav-link" href="{{ route('pages.show', ['slug' => 'blog']) }}">Blog</a></li>
                <li><a class="btn btn-plum nav-cta" href="{{ route('pages.show', ['slug' => 'contact']) }}">Book a consultation <span aria-hidden="true">↗</span></a></li>
            </ul></div>
        </nav>
    </header>
    <main>@yield('content')</main>
    @include('layouts.partials.footer')
    @include('layouts.partials.floating-contact')
</body>
</html>
