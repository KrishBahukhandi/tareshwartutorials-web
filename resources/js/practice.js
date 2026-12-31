const draftKey = 'tt-practice-draft';

function readDraft() {
    try {
        return JSON.parse(sessionStorage.getItem(draftKey) ?? 'null');
    } catch {
        return null;
    }
}

const form = document.querySelector('[data-practice-attempt]');
if (form) {
    const questions = Array.from(form.querySelectorAll('[data-practice-question]'));
    const radios = questions.map(question => Array.from(question.querySelectorAll('input[type=radio]')));
    const progress = form.querySelector('progress');
    const step = form.querySelector('[data-practice-step]');
    const count = form.querySelector('[data-practice-count]');
    const notice = form.querySelector('[data-practice-notice]');
    const navigator = form.querySelector('[data-practice-map]');
    const navigatorDetails = navigator.querySelector('details');
    const navigatorButtons = Array.from(navigator.querySelectorAll('[data-practice-jump]'));
    const review = form.querySelector('[data-practice-review]');
    const choices = Array.from(review.querySelectorAll('[data-practice-choice]'));
    const navigation = form.querySelector('[data-practice-navigation]');
    const previous = form.querySelector('[data-practice-previous]');
    const next = form.querySelector('[data-practice-next]');
    const submit = form.querySelector('[data-practice-submit]');
    const draft = readDraft();
    const isWide = window.matchMedia('(min-width: 1024px)');

    let current = 0;
    let reviewing = false;
    let editing = false;

    const selected = () => radios.map(options => options.find(option => option.checked));

    function update() {
        const answers = selected();
        const answered = answers.filter(Boolean).length;
        progress.value = answered;
        count.textContent = `${answered} of ${questions.length} answered`;

        answers.forEach((answer, index) => {
            const button = navigatorButtons[index];
            button.dataset.answered = Boolean(answer);
            button.setAttribute('aria-label', `Question ${index + 1}, ${answer ? 'answered' : 'unanswered'}`);
            const selectedOption = answer?.closest('label').querySelector('[data-practice-option]');
            choices[index].textContent = selectedOption?.textContent ?? 'Unanswered';
            choices[index].lang = selectedOption?.lang || 'en';
        });

        try {
            sessionStorage.setItem(draftKey, JSON.stringify({
                attempt: form.dataset.practiceAttempt,
                answers: answers.map(answer => answer?.value ?? null),
                question: current,
                reviewing,
            }));
        } catch {
            // The form still works when session storage is unavailable.
        }
    }

    function showScreen(focus = true) {
        questions.forEach((question, index) => {
            question.hidden = reviewing || index !== current;
            navigatorButtons[index].toggleAttribute('data-current', !reviewing && index === current);
            if (!reviewing && index === current) {
                navigatorButtons[index].setAttribute('aria-current', 'step');
            } else {
                navigatorButtons[index].removeAttribute('aria-current');
            }
        });

        step.textContent = reviewing ? 'Review' : `Question ${current + 1} of ${questions.length}`;
        previous.disabled = current === 0;
        next.querySelector('span').textContent = editing || current === questions.length - 1
            ? 'Review answers'
            : 'Next question';
        navigation.hidden = reviewing;
        review.hidden = !reviewing;
        submit.hidden = !reviewing;
        update();

        if (focus) {
            const heading = reviewing ? review.querySelector('h2') : questions[current].querySelector('[data-practice-heading]');
            heading.focus();
        }
    }

    if (draft?.attempt === form.dataset.practiceAttempt) {
        radios.forEach((options, index) => {
            if (options.some(option => option.checked)) return;
            const saved = options.find(option => option.value === draft.answers?.[index]);
            if (saved) saved.checked = true;
        });

        if (Number.isInteger(draft.question) && draft.question >= 0 && draft.question < questions.length) {
            current = draft.question;
        }
        reviewing = draft.reviewing === true;
    }

    form.noValidate = true;
    form.querySelector('[data-practice-progress]').hidden = false;
    form.querySelector('[data-practice-return]').hidden = false;
    navigator.hidden = false;
    navigatorDetails.open = isWide.matches;
    isWide.addEventListener('change', event => { navigatorDetails.open = event.matches; });
    showScreen(false);

    form.addEventListener('change', event => {
        if (event.target.matches('input[type=radio]')) {
            notice.hidden = true;
            update();
        }
    });

    form.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button || !form.contains(button)) return;

        if (button.hasAttribute('data-practice-jump')) {
            current = Number(button.dataset.practiceJump);
            editing = reviewing && review.contains(button);
            reviewing = false;
            if (navigator.contains(button) && !isWide.matches) navigatorDetails.open = false;
        } else if (button === previous) {
            current--;
        } else if (button === next) {
            if (editing || current === questions.length - 1) {
                reviewing = true;
                editing = false;
            } else {
                current++;
            }
        } else if (button.hasAttribute('data-practice-open-review')) {
            reviewing = true;
            editing = false;
            if (!isWide.matches) navigatorDetails.open = false;
        } else if (button.hasAttribute('data-practice-return')) {
            reviewing = false;
        } else {
            return;
        }
        showScreen();
    });

    form.addEventListener('submit', event => {
        const firstUnanswered = selected().findIndex(answer => !answer);
        if (firstUnanswered === -1) return;

        event.preventDefault();
        current = firstUnanswered;
        reviewing = false;
        editing = true;
        notice.textContent = `Answer question ${current + 1} before submitting the test.`;
        notice.hidden = false;
        showScreen();
    });
}

const completed = document.querySelector('[data-practice-completed]');
if (completed && readDraft()?.attempt === completed.dataset.practiceCompleted) {
    try {
        sessionStorage.removeItem(draftKey);
    } catch {
        // Storage access is optional for the completed screen.
    }
}

const filters = document.querySelector('[data-practice-filters]');
if (filters) {
    const results = document.querySelectorAll('[data-practice-correct]');
    filters.hidden = false;

    filters.addEventListener('click', event => {
        const button = event.target.closest('[data-practice-filter]');
        if (!button) return;

        filters.querySelectorAll('button').forEach(filter => {
            filter.setAttribute('aria-pressed', String(filter === button));
        });
        results.forEach(result => {
            result.hidden = button.dataset.practiceFilter === 'missed' && result.dataset.practiceCorrect === 'true';
        });
    });
}
