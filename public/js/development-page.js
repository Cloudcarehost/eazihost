document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('quoteModal');
    if (!modal) return;
    const closeButton = document.getElementById('closeModal');
    const title = document.getElementById('modalTitle');
    const emailButton = document.getElementById('openEmailBtn');
    const copyButton = document.getElementById('copyEmailBtn');
    const email = 'info@cloudcarehost.com';
    let opener;
    const titles = { website: 'Website Quote Request', 'mobile-app': 'Mobile App Quote Request', enterprise: 'Enterprise Software Quote Request', custom: 'Custom Project Quote' };
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-labelledby', 'modalTitle');
    function close() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.documentElement.style.overflow = '';
        opener?.focus();
    }
    document.querySelectorAll('.quote-btn').forEach(button => {
        button.addEventListener('click', () => {
            opener = button;
            title.textContent = titles[button.dataset.type] || titles.custom;
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            document.documentElement.style.overflow = 'hidden';
            closeButton.focus();
        });
    });
    closeButton.addEventListener('click', close);
    modal.addEventListener('click', event => { if (event.target === modal) close(); });
    modal.addEventListener('keydown', event => {
        if (event.key === 'Escape') { event.preventDefault(); close(); }
        if (event.key === 'Tab') {
            const buttons = [closeButton, emailButton, copyButton];
            if (event.shiftKey && document.activeElement === buttons[0]) { event.preventDefault(); buttons.at(-1).focus(); }
            else if (!event.shiftKey && document.activeElement === buttons.at(-1)) { event.preventDefault(); buttons[0].focus(); }
        }
    });
    emailButton.addEventListener('click', () => {
        const subject = encodeURIComponent(title.textContent);
        const body = encodeURIComponent('Hi CloudCareHost,\n\nI would like a quote for my project.\nProject type:\nBrief description:\nContact details:\n\nThanks');
        window.location.href = `mailto:${email}?subject=${subject}&body=${body}`;
    });
    copyButton.addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(email); copyButton.textContent = 'Copied!'; }
        catch { copyButton.textContent = 'Copy info@cloudcarehost.com'; }
    });
});
