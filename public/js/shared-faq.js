// Normalize public FAQ content to the same native disclosure layout.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.cch-public-content section').forEach(section => {
        if (section.closest('.ho-page')) return;
        const heading = section.querySelector('h2');
        if (!heading || !/frequently asked|\bfaq\b/i.test(heading.textContent)) return;
        const entries = [];
        section.querySelectorAll('details, button').forEach(control => {
            if (control.tagName === 'DETAILS') {
                const summary = control.querySelector('summary');
                if (!summary) return;
                const copy = control.cloneNode(true);
                copy.querySelector('summary').remove();
                entries.push({ node: control, question: summary.textContent.replace(/[+−]\s*$/, ''), answer: copy.innerHTML });
            } else {
                const answer = control.nextElementSibling;
                if (!answer || !answer.textContent.trim() || control.closest('details')) return;
                const copy = control.cloneNode(true);
                copy.querySelectorAll('i,svg').forEach(icon => icon.remove());
                entries.push({ node: control.parentElement, question: copy.textContent.replace(/[+−]\s*$/, ''), answer: answer.innerHTML });
            }
        });
        if (!entries.length) return;
        let container = entries[0].node.parentElement;
        while (container && !entries.every(entry => container.contains(entry.node))) container = container.parentElement;
        if (!container || container === section || container.contains(heading)) return;
        const list = document.createElement('div');
        list.className = 'cch-shared-faq';
        entries.forEach(entry => {
            const details = document.createElement('details');
            const summary = document.createElement('summary');
            summary.textContent = entry.question.replace(/\s+/g, ' ').trim();
            const answer = document.createElement('div');
            answer.className = 'cch-shared-faq-answer';
            answer.innerHTML = entry.answer;
            answer.querySelectorAll('[hidden], .hidden').forEach(el => { el.removeAttribute('hidden'); el.classList.remove('hidden'); });
            details.append(summary, answer);
            list.append(details);
        });
        container.replaceChildren(list);
        container.className = 'cch-shared-faq-container';
        section.classList.add('cch-faq-section');
        heading.classList.add('cch-faq-heading');
        let kicker = section.querySelector('.nj-kicker');
        if (!kicker) {
            kicker = document.createElement('span');
            kicker.textContent = 'Answers to your questions';
            heading.before(kicker);
        }
        kicker.classList.add('cch-faq-kicker');
        const headingParent = heading.parentElement;
        if (headingParent !== container && !headingParent.contains(container)) headingParent.classList.add('cch-faq-intro');
    });
});
