(function() {
    const modalTriggers = document.querySelectorAll('[data-open-modal]');
    const modals = document.querySelectorAll('.modal');
    const closeButtons = document.querySelectorAll('[data-close-modal]');
    const cookieBanner = document.getElementById('cookie-banner');
    const acceptCookies = document.getElementById('accept-cookies');

    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', () => {
            const target = document.getElementById(trigger.dataset.openModal);
            if (target) target.setAttribute('aria-hidden', 'false');
        });
    });

    closeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('.modal');
            if (modal) modal.setAttribute('aria-hidden', 'true');
        });
    });

    modals.forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.setAttribute('aria-hidden', 'true');
        });
    });

    if (cookieBanner && acceptCookies) {
        const consent = localStorage.getItem('cookie-consent');
        if (!consent) {
            cookieBanner.style.display = 'block';
        }
        acceptCookies.addEventListener('click', () => {
            localStorage.setItem('cookie-consent', 'accepted');
            cookieBanner.style.display = 'none';
        });
    }
})();
