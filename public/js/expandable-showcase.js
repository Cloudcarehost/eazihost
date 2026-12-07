/* Progressive enhancement for Hostinger-style horizontal expanding cards. */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-expand-row]').forEach((row) => {
        const cards = Array.from(row.querySelectorAll('.cch-expand-card'));
        if (!cards.length) return;

        const activate = (target) => {
            cards.forEach((card) => {
                card.classList.toggle('is-active', card === target);
            });
        };

        if (!cards.some((card) => card.classList.contains('is-active'))) {
            activate(cards[0]);
        }

        cards.forEach((card) => {
            card.addEventListener('mouseenter', () => activate(card));
            card.addEventListener('focusin', () => activate(card));
            if (card.tagName !== 'A') {
                card.addEventListener('click', () => activate(card));
            }
        });
    });
});
