document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-nav-toggle]');
    if (toggle) {
        const open = document.body.classList.toggle('nav-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    const panelToggle = event.target.closest('[data-panel-toggle]');
    if (panelToggle) {
        const open = document.body.classList.toggle('panel-open');
        panelToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (event.target.closest('[data-panel-close]') || event.target.closest('.side-nav a')) {
        document.body.classList.remove('panel-open');
        document.querySelector('[data-panel-toggle]')?.setAttribute('aria-expanded', 'false');
    }

    const insert = event.target.closest('[data-insert]');
    if (insert) {
        const template = document.getElementById(insert.dataset.insert);
        const area = document.querySelector(insert.dataset.target || '#reply-body');
        if (template && area) {
            area.value = template.textContent.trim();
            area.focus();
        }
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    document.body.classList.remove('nav-open', 'panel-open');
    document.querySelector('[data-nav-toggle]')?.setAttribute('aria-expanded', 'false');
    document.querySelector('[data-panel-toggle]')?.setAttribute('aria-expanded', 'false');
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});
