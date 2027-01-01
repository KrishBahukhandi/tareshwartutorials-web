const theme = document.querySelector('.theme-button');
if (theme) {
    const root = document.documentElement;
    theme.hidden = false;
    theme.setAttribute('aria-pressed', root.dataset.theme === 'dark');
    theme.addEventListener('click', () => {
        const dark = root.dataset.theme !== 'dark';
        root.dataset.theme = dark ? 'dark' : 'light';
        theme.setAttribute('aria-pressed', dark);
        try {
            localStorage.setItem('notes-theme', root.dataset.theme);
        } catch {
            // Private browsing can disable persistent storage.
        }
    });
}

const menu = document.querySelector('.menu-button');
if (menu) {
    const links = document.getElementById(menu.getAttribute('aria-controls'));
    const mobile = window.matchMedia('(max-width: 740px)');
    const isOpen = () => menu.getAttribute('aria-expanded') === 'true';

    function toggleMenu(open) {
        menu.setAttribute('aria-expanded', String(open));
        menu.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
        links.classList.toggle('open', open);
    }

    menu.hidden = false;
    links.classList.add('collapsible');
    menu.addEventListener('click', () => {
        toggleMenu(!isOpen());
        if (isOpen()) links.querySelector('a')?.focus();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            toggleMenu(false);
            menu.focus();
        }
    });
    document.addEventListener('click', (event) => {
        if (isOpen() && !menu.contains(event.target) && !links.contains(event.target)) toggleMenu(false);
    });
    document.addEventListener('focusin', (event) => {
        if (isOpen() && !menu.contains(event.target) && !links.contains(event.target)) toggleMenu(false);
    });
    mobile.addEventListener('change', () => {
        if (!mobile.matches) toggleMenu(false);
    });
}

const openPdf = document.querySelector('[data-open-pdf]');
if (openPdf && navigator.pdfViewerEnabled) {
    const reader = document.querySelector('.reader');
    const frame = reader.querySelector('iframe');
    const closePdf = reader.querySelector('[data-close-pdf]');
    openPdf.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        if (reader.hidden) {
            frame.src = openPdf.href;
            reader.hidden = false;
        }
        closePdf.focus({ preventScroll: true });
        reader.scrollIntoView({ block: 'start' });
    });
    closePdf.addEventListener('click', () => {
        reader.hidden = true;
        frame.removeAttribute('src');
        openPdf.focus();
    });
}

const classInput = document.querySelector('[data-note-class]');
if (classInput) {
    const subjectInput = document.getElementById('subject');
    const subjects = JSON.parse(classInput.dataset.noteClass);
    const updateSubjects = (selected) => {
        const choices = Object.values(subjects[classInput.value] ?? {}).flat();
        subjectInput.replaceChildren(new Option('Select subject', ''));
        for (const subject of choices) {
            subjectInput.add(new Option(subject, subject, false, subject === selected));
        }
    };
    updateSubjects(subjectInput.dataset.selected);
    classInput.addEventListener('change', () => updateSubjects(''));
}

document.querySelectorAll('form[data-delete-note]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm('Delete this note and its PDF?')) event.preventDefault();
    });
});

if (document.querySelector('[data-practice-attempt], [data-practice-completed]')) {
    import('./practice.js');
}

const practiceFilters = document.querySelector('[data-practice-filters]');
if (practiceFilters) {
    const classField = practiceFilters.elements.namedItem('class');
    const subjectField = practiceFilters.elements.namedItem('subject');
    const placeholder = subjectField.options[0];
    const groups = Array.from(subjectField.querySelectorAll('optgroup'));
    const submit = practiceFilters.querySelector('button[type="submit"]');

    function updatePracticeSubjects(selected = '') {
        const group = groups.find(option => option.dataset.class === classField.value);
        const options = group ? Array.from(group.querySelectorAll('option'), option => option.cloneNode(true)) : [];
        subjectField.replaceChildren(placeholder, ...options);
        subjectField.value = options.some(option => option.value === selected) ? selected : '';
        subjectField.disabled = options.length === 0;
        submit.disabled = !subjectField.value;
        placeholder.textContent = classField.value && !options.length ? 'No subjects available' : 'Choose subject';
    }

    classField.addEventListener('change', () => updatePracticeSubjects());
    subjectField.addEventListener('change', () => { submit.disabled = !subjectField.value; });
    updatePracticeSubjects(subjectField.value);
}
