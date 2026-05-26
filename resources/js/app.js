import './bootstrap';

const formatDate = (value) => {
    if (!value) {
        return new Date().toLocaleDateString(undefined, {
            month: 'long',
            day: 'numeric',
            year: 'numeric',
        });
    }

    const date = new Date(`${value}T00:00:00`);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return date.toLocaleDateString(undefined, {
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    });
};

const setPreviewImage = (preview, key, url) => {
    const image = preview.querySelector(`[data-preview-image="${key}"]`);

    if (!image) {
        return;
    }

    image.src = url;
    image.classList.toggle('hidden', !url);

    if (key === 'signature') {
        const line = preview.querySelector('[data-preview-signature-line]');
        line?.classList.toggle('hidden', Boolean(url));
    }
};

const syncField = (form, preview, input) => {
    const field = input.dataset.previewInput;

    if (!field) {
        return;
    }

    if (field === 'layout') {
        preview.dataset.layout = input.value || 'ribbon-honor';
        return;
    }

    if (field === 'font_family') {
        const font = input.selectedOptions[0]?.dataset.font || 'Georgia, "Times New Roman", serif';
        preview.style.setProperty('--cert-font', font);
        return;
    }

    const cssVariables = {
        background_color: '--cert-bg',
        border_color: '--cert-border',
        accent_color: '--cert-accent',
        text_color: '--cert-text',
    };

    if (cssVariables[field]) {
        preview.style.setProperty(cssVariables[field], input.value);
        const display = form.querySelector(`[data-color-display="${field}"]`);

        if (display) {
            display.value = input.value;
        }

        return;
    }

    const target = preview.querySelector(`[data-preview-text="${field}"]`);

    if (!target) {
        return;
    }

    if (field === 'issued_on') {
        target.textContent = formatDate(input.value);
        return;
    }

    const fallbacks = {
        recipient_name: 'Recipient Name',
        event_title: 'Event Title',
        description: 'Presented in recognition of outstanding participation and achievement.',
    };

    target.textContent = input.value || fallbacks[field] || '';
};

const initCertificateForm = (form) => {
    const preview = form.querySelector('[data-certificate-preview]');

    if (!preview) {
        return;
    }

    const templateDefaultsElement = form.querySelector('[data-template-defaults]');
    let templateDefaults = {};

    if (templateDefaultsElement) {
        try {
            templateDefaults = JSON.parse(templateDefaultsElement.textContent);
        } catch (error) {
            templateDefaults = {};
        }
    }

    form.querySelectorAll('[data-preview-input]').forEach((input) => {
        syncField(form, preview, input);
        input.addEventListener('input', () => syncField(form, preview, input));
        input.addEventListener('change', () => syncField(form, preview, input));
    });

    form.querySelector('[data-template-select]')?.addEventListener('change', (event) => {
        const defaults = templateDefaults[event.target.value] || {};

        Object.entries(defaults).forEach(([field, value]) => {
            const input = form.querySelector(`[name="${field}"]`);

            if (!input) {
                return;
            }

            input.value = value;
            syncField(form, preview, input);
        });
    });

    form.querySelectorAll('[data-preview-file]').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files?.[0];

            if (!file) {
                return;
            }

            const url = URL.createObjectURL(file);
            const key = input.dataset.previewFile;

            if (key === 'background') {
                preview.style.backgroundImage = `linear-gradient(rgba(248, 245, 239, .88), rgba(248, 245, 239, .88)), url("${url}")`;
                preview.style.backgroundSize = 'cover';
                preview.style.backgroundPosition = 'center';
                return;
            }

            setPreviewImage(preview, key, url);
        });
    });
};

document.querySelectorAll('[data-mobile-menu-button]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelector('[data-mobile-menu]')?.classList.toggle('hidden');
    });
});

document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Delete this certificate permanently?')) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('[data-certificate-form]').forEach(initCertificateForm);
