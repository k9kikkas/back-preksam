document.querySelectorAll('[data-validate-form]').forEach((form) => {
    const fields = [...form.querySelectorAll('input, textarea, select')];

    const showFieldError = (field) => {
        const wrapper = field.closest('.field');
        let error = wrapper.querySelector('.client-error');

        if (field.checkValidity()) {
            field.classList.remove('is-invalid');
            error?.remove();
            return;
        }

        field.classList.add('is-invalid');
        if (!error) {
            error = document.createElement('p');
            error.className = 'error-text client-error';
            error.setAttribute('role', 'alert');
            wrapper.append(error);
        }

        error.textContent = field.validity.valueMissing
            ? 'Palun täida see väli.'
            : 'Palun kontrolli sisestatud andmeid.';
    };

    form.addEventListener('submit', (event) => {
        fields.forEach(showFieldError);
        const firstInvalidField = fields.find((field) => !field.checkValidity());

        if (firstInvalidField) {
            event.preventDefault();
            firstInvalidField.focus();
        }
    });

    fields.forEach((field) => field.addEventListener('input', () => showFieldError(field)));
});
