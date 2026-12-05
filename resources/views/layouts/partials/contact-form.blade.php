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
    <button class="btn btn-plum btn-lg" type="submit">Send private enquiry <span>↗</span></button>
    <p class="form-status" id="contact-status" role="status" aria-live="polite"></p>
    <p class="form-fineprint">By sending this form, you’re asking Astro Kundan to contact you about your enquiry.</p>
</form>
