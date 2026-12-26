<form class="contact-form" id="contact-form">
    <div class="form-row">
        <label for="name">Your name</label>
        <input id="name" name="name" autocomplete="name" required maxlength="255" placeholder="Name">
    </div>
    <div class="form-row">
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" autocomplete="email" required maxlength="255" placeholder="you@example.com">
    </div>
    <div class="form-row">
        <label for="phone">Phone number <span>(optional)</span></label>
        <input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="20" placeholder="Best number to reach you">
    </div>
    <div class="form-row">
        <label for="subject">What would you like to discuss?</label>
        <input id="subject" name="subject" maxlength="255" value="{{ request('service') }}" placeholder="For example, relationship guidance">
    </div>
    <div class="form-row">
        <label for="message">Your message</label>
        <textarea id="message" name="message" required maxlength="5000" rows="5" placeholder="Share a little about your question..."></textarea>
    </div>
    <input type="hidden" name="source" value="Website contact form">
    <div class="form-privacy-consent">
        <input id="privacy_consent" name="privacy_consent" type="checkbox" value="1" required>
        <label for="privacy_consent">I agree that Astrologer Kundan Swami may use the details I submit to respond to this enquiry. Read the <a href="{{ route('pages.show', ['slug' => 'privacy-policy']) }}">Privacy Policy</a>.</label>
    </div>
    <button class="btn btn-plum btn-lg" type="submit">Send private enquiry <span>↗</span></button>
    <p class="form-status" id="contact-status" role="status" aria-live="polite"></p>
    <p class="form-fineprint">Please share only the information needed for a reply. Avoid including passwords, payment details, or sensitive personal information.</p>
</form>
<div class="contact-success" id="contact-success" role="status" aria-live="polite" tabindex="-1" hidden>
    <span class="contact-success-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
    </span>
    <h3>Enquiry sent</h3>
    <p>Thank you! Your enquiry has been sent successfully.</p>
    <button class="btn btn-plum" type="button" id="contact-send-another">Send another enquiry</button>
</div>
