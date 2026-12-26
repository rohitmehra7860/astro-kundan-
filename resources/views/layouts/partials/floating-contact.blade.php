@php
    $whatsappNumber = \App\Support\ContactButtonNumber::digits(\App\Models\Setting::get('floating_whatsapp_number', ''));
    $callNumber = \App\Support\ContactButtonNumber::digits(\App\Models\Setting::get('floating_call_number', ''));
    $callPrefix = str_starts_with(trim((string) \App\Models\Setting::get('floating_call_number', '')), '+') ? '+' : '';
@endphp
@if($whatsappNumber)
    <a class="floating-contact floating-whatsapp" href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp (opens in a new tab)">
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M12.04 2a9.86 9.86 0 0 0-8.53 14.8L2.1 22l5.33-1.4A9.9 9.9 0 1 0 12.04 2Zm0 17.9a8.1 8.1 0 0 1-4.13-1.13l-.3-.18-3.16.83.84-3.08-.2-.32a8.1 8.1 0 1 1 6.95 3.88Zm4.44-6.06c-.24-.12-1.44-.71-1.66-.79-.22-.08-.38-.12-.54.12-.16.24-.62.79-.76.95-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.95-1.21-.72-.64-1.21-1.44-1.35-1.68-.14-.24-.01-.37.11-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.41-.54-.42h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2 0 1.18.86 2.32.98 2.48.12.16 1.69 2.58 4.1 3.62.57.25 1.02.4 1.37.51.58.18 1.1.15 1.51.09.46-.07 1.44-.59 1.64-1.16.2-.58.2-1.08.14-1.18-.06-.1-.22-.16-.46-.28Z"/></svg>
        <span>WhatsApp</span>
    </a>
@endif
@if($callNumber)
    <a class="floating-contact floating-call" href="tel:{{ $callPrefix }}{{ $callNumber }}" aria-label="Call us">
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M6.62 2.9a1.5 1.5 0 0 1 1.64.43l2.26 2.74a1.5 1.5 0 0 1-.08 2.01L9.1 9.43a15.5 15.5 0 0 0 5.47 5.47l1.35-1.34a1.5 1.5 0 0 1 2.01-.08l2.74 2.26a1.5 1.5 0 0 1 .43 1.64l-.7 2.1a2.4 2.4 0 0 1-2.53 1.63C9.93 20.28 3.72 14.07 2.89 6.13A2.4 2.4 0 0 1 4.52 3.6l2.1-.7Z"/></svg>
        <span>Call</span>
    </a>
@endif
