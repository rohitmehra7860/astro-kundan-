import 'bootstrap';

const form = document.querySelector('#contact-form');
if (form) {
    const success = document.querySelector('#contact-success');
    const sendAnother = document.querySelector('#contact-send-another');
    sendAnother?.addEventListener('click', () => {
        success.hidden = true;
        form.hidden = false;
        form.querySelector('[name="name"]')?.focus();
    });
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const button = form.querySelector('button[type="submit"]');
        const status = document.querySelector('#contact-status');
        const payload = Object.fromEntries(new FormData(form).entries());
        button.disabled = true;
        status.classList.remove('error');
        status.textContent = 'Sending your enquiry…';
        try {
            const response = await fetch('/api/contact-leads', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload),
            });
            let result;
            try {
                result = await response.json();
            } catch {
                throw new Error('There was a problem sending your enquiry. Please try again later.');
            }
            if (!response.ok) {
                const firstError = Object.values(result.errors ?? {}).flat()[0];
                throw new Error(firstError ?? result.message ?? 'Please check the form and try again.');
            }
            if (result.notification_sent !== true) {
                status.classList.add('error');
                status.textContent = result.message ?? 'There was a problem sending the enquiry. Please try again later.';
                return;
            }
            form.reset();
            status.textContent = '';
            form.hidden = true;
            success.hidden = false;
            success.focus();
        } catch (error) {
            status.classList.add('error');
            status.textContent = error instanceof TypeError
                ? 'There was a connection problem. Please try again later.'
                : (error.message ?? 'We could not send your enquiry. Please try again.');
        } finally {
            button.disabled = false;
        }
    });
}

if (window.matchMedia('(prefers-reduced-motion: no-preference)').matches && 'IntersectionObserver' in window) {
    const revealTargets = document.querySelectorAll(
        '.service-card, .journal-card, .process-grid article, .approach-card, .prepare-list li, .location-card, .faq-item, .about-grid, .about-page-grid, .contact-form, .contact-aside, .detail-grid, .page-hero > .container, .article-wrap, .topic-explore-section .popular-topics'
    );

    document.documentElement.classList.add('motion-ready');

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });

    revealTargets.forEach((element, index) => {
        element.classList.add('reveal-on-scroll');
        element.style.setProperty('--reveal-delay', `${(index % 4) * 80}ms`);
        revealObserver.observe(element);
    });
}
