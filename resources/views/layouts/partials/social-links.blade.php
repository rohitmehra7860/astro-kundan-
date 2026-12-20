@if(!empty($socialLinks))
    <nav class="{{ $className }}" aria-label="Social media links">
        @foreach($socialLinks as $profile)
            <a class="social-icon social-icon--{{ $profile['platform'] }}" href="{{ $profile['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Visit Astrologer Kundan Swami on {{ $profile['label'] }}" title="{{ $profile['label'] }}">
                @if(!empty($socialIconUrls[$profile['icon_id'] ?? '']))
                    <img src="{{ $socialIconUrls[$profile['icon_id']] }}" alt="" loading="lazy">
                @else
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        @switch($profile['platform'])
                            @case('facebook')
                                <path d="M13.4 21v-8.2h2.8l.4-3.2h-3.2V7.5c0-.9.3-1.6 1.6-1.6h1.7V3.1c-.3 0-1.4-.1-2.6-.1-2.6 0-4.4 1.6-4.4 4.5v2.1H6.8v3.2h2.9V21h3.7z"/>
                                @break
                            @case('instagram')
                                <rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="2"/>
                                <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/>
                                <circle cx="17.7" cy="6.6" r="1.2"/>
                                @break
                            @case('youtube')
                                <path d="M23 7.1a3 3 0 0 0-2.1-2.2C19 4.4 12 4.4 12 4.4s-7 0-8.9.5A3 3 0 0 0 1 7.1 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.9 3 3 0 0 0 2.1 2.2c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.2 31 31 0 0 0 .5-4.9 31 31 0 0 0-.5-4.9ZM9.7 15.6V8.4l6.2 3.6-6.2 3.6Z"/>
                                @break
                            @case('linkedin')
                                <path d="M5.2 8.6a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM3.5 10h3.4v10.5H3.5V10Zm5.4 0h3.2v1.4h.1a3.5 3.5 0 0 1 3.1-1.7c3.3 0 3.9 2.1 3.9 4.8v6h-3.4v-5.3c0-1.3 0-2.9-1.8-2.9s-2.1 1.4-2.1 2.8v5.4H8.9V10Z"/>
                                @break
                            @case('twitter')
                                <path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3L12 14.8 5.7 22H2.5l7.3-8.4L1.8 2h6.5l4.5 6.7L18.9 2Zm-1.1 18h1.7L7.3 3.9H5.5L17.8 20Z"/>
                                @break
                            @case('tiktok')
                                <path d="M19.6 7.4a5.6 5.6 0 0 1-3.4-1.1v7.1a6.1 6.1 0 1 1-5.3-6v3.4a2.8 2.8 0 1 0 1.9 2.6V2.5h3.4c.2 2 1.5 3.6 3.4 4.1v.8Z"/>
                                @break
                            @case('pinterest')
                                <path d="M12 2a10 10 0 0 0-3.7 19.3c-.1-.8-.2-2 .1-2.9l1.3-5.4s-.3-.6-.3-1.5c0-1.4.8-2.5 1.8-2.5.9 0 1.3.7 1.3 1.5 0 .9-.6 2.3-.9 3.6-.3 1.1.5 2 1.6 2 1.9 0 3.3-2 3.3-4.9 0-2.6-1.9-4.4-4.5-4.4-3.1 0-4.9 2.3-4.9 4.7 0 .9.4 1.9.8 2.4.1.2.2.3.1.6l-.3 1c0 .2-.2.3-.4.2-1.3-.6-2.1-2.4-2.1-3.9 0-3.2 2.3-6.2 6.8-6.2 3.6 0 6.4 2.6 6.4 6.1 0 3.7-2.3 6.7-5.4 6.7-1.1 0-2.2-.6-2.6-1.3l-.7 2.7c-.3 1-.9 2-1.3 2.8A10 10 0 1 0 12 2Z"/>
                                @break
                            @case('github')
                                <path d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.8c-2.8.6-3.4-1.2-3.4-1.2-.5-1.1-1.1-1.4-1.1-1.4-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.7.4-1.1.7-1.4-2.2-.2-4.6-1.1-4.6-5a3.9 3.9 0 0 1 1-2.7 3.6 3.6 0 0 1 .1-2.7s.8-.3 2.8 1a9.6 9.6 0 0 1 5.1 0c2-1.3 2.8-1 2.8-1a3.6 3.6 0 0 1 .1 2.7 3.9 3.9 0 0 1 1 2.7c0 3.9-2.4 4.8-4.6 5 .4.3.7.9.7 1.8V21c0 .3.2.6.7.5A10 10 0 0 0 12 2Z"/>
                                @break
                            @default
                                <path d="M10.6 13.4a1 1 0 0 1 0-1.4l3-3a3 3 0 0 1 4.2 4.2l-1.7 1.7a3 3 0 0 1-4.2 0 1 1 0 0 1 1.4-1.4 1 1 0 0 0 1.4 0l1.7-1.7a1 1 0 0 0-1.4-1.4l-3 3a1 1 0 0 1-1.4 0Zm2.8-2.8a1 1 0 0 1 0 1.4l-3 3a3 3 0 0 1-4.2-4.2l1.7-1.7a3 3 0 0 1 4.2 0 1 1 0 0 1-1.4 1.4 1 1 0 0 0-1.4 0l-1.7 1.7a1 1 0 0 0 1.4 1.4l3-3a1 1 0 0 1 1.4 0Z"/>
                        @endswitch
                    </svg>
                @endif
            </a>
        @endforeach
    </nav>
@endif
