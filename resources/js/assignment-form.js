const form = document.querySelector('#assignment-form');
const fields = form.elements;
const subject = fields.subject_id;
const chapter = fields.chapter_id;
const subjects = Array.from(subject.options).slice(1);
const chapters = Array.from(chapter.options).slice(1);

function filterOptions(select, options, parent) {
    const selected = select.value;
    const matches = options.filter(option => option.dataset.parent === parent);
    select.replaceChildren(select.options[0], ...matches);
    select.value = matches.some(option => option.value === selected) ? selected : '';
}

function refresh() {
    filterOptions(subject, subjects, fields.class_id.value);
    filterOptions(chapter, chapters, subject.value);
    const manual = fields.source.value === 'manual';
    fields.csv.disabled = manual;
    form.querySelector('[data-button-label]').textContent = manual ? 'Create draft and add question' : 'Save draft';
    for (const panel of form.querySelectorAll('[data-source]')) {
        panel.hidden = panel.dataset.source !== fields.source.value;
    }
    const full = fields.scope.value === 'full';
    chapter.disabled = full;
    chapter.closest('label').hidden = full;
    for (const panel of form.querySelectorAll('[data-template]')) {
        panel.hidden = panel.dataset.template !== fields.scope.value;
    }
}

form.addEventListener('change', event => {
    if (['class_id', 'subject_id', 'scope', 'source'].includes(event.target.name)) {
        refresh();
    }
});
form.addEventListener('submit', () => {
    form.querySelector('button[type="submit"]').disabled = true;
});
window.addEventListener('pageshow', () => {
    form.querySelector('button[type="submit"]').disabled = false;
    refresh();
});
refresh();

for (const button of document.querySelectorAll('[data-copy-link]')) {
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copyLink);
            button.textContent = 'Link copied';
        } catch {
            button.textContent = 'Select the link below to copy';
        }
        setTimeout(() => { button.textContent = 'Copy link'; }, 3000);
    });
}
