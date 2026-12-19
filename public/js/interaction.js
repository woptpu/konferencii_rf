(() => {
    const pending = new Map();

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (event.defaultPrevented || (form.method !== 'post' && !form.hasAttribute('data-loading'))) return;

        if (pending.has(form)) {
            event.preventDefault();
            return;
        }

        const button = event.submitter || form.querySelector('button[type="submit"], button:not([type])');
        if (!(button instanceof HTMLButtonElement)) return;

        pending.set(form, {button, content: [...button.childNodes]});
        form.setAttribute('aria-busy', 'true');
        button.classList.add('is-submitting');
        button.setAttribute('aria-disabled', 'true');

        const spinner = document.createElement('span');
        spinner.className = 'submit-spinner';
        spinner.setAttribute('aria-hidden', 'true');
        button.replaceChildren(spinner, 'Обработка…');
    });

    window.addEventListener('pageshow', () => {
        for (const [form, {button, content}] of pending) {
            button.replaceChildren(...content);
            button.classList.remove('is-submitting');
            button.removeAttribute('aria-disabled');
            form.removeAttribute('aria-busy');
        }
        pending.clear();
    });
})();
