const languages = [
    'English', 'Español', 'Français', 'Deutsch', 'Italiano', 'Português', 'Nederlands', 'Polski',
    'Українська', 'Русский', '日本語', '한국어', '中文', 'العربية', 'हिन्दी', 'Türkçe', 'Svenska',
    'Norsk', 'Dansk', 'Suomi', 'Čeština', 'Ελληνικά', 'עברית', 'ไทย', 'Tiếng Việt',
    'Bahasa Indonesia', 'Română', 'Magyar', 'Български', 'Bahasa Melayu',
];
const languageList = document.getElementById('langs');
const languageButtons = languages.map((language, index) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = language;
    button.setAttribute('aria-pressed', 'false');
    button.addEventListener('click', () => {
        languageButtons.forEach((item, buttonIndex) => {
            const isSelected = buttonIndex === index;
            item.classList.toggle('active', isSelected);
            item.setAttribute('aria-pressed', String(isSelected));
        });
    });
    languageList.appendChild(button);
    return button;
});
languageButtons[0].classList.add('active');
languageButtons[0].setAttribute('aria-pressed', 'true');

const form = document.getElementById('signup');
const nameInput = document.getElementById('name');
const emailInput = document.getElementById('email');
const formError = document.getElementById('form-error');
const success = document.getElementById('success');
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

function setFieldError(input, message) {
    const field = document.getElementById(`field-${input.name}`);
    const error = document.getElementById(`${input.name}-error`);
    const hasError = Boolean(message);

    field.classList.toggle('has-error', hasError);
    input.setAttribute('aria-invalid', String(hasError));
    error.hidden = !hasError;
}

function clearErrors() {
    setFieldError(nameInput, '');
    setFieldError(emailInput, '');
    formError.hidden = true;
}

function validate() {
    const nameIsValid = nameInput.value.trim().length > 0;
    const emailIsValid = emailPattern.test(emailInput.value.trim());

    setFieldError(nameInput, nameIsValid ? '' : 'Please enter your name.');
    setFieldError(emailInput, emailIsValid ? '' : 'Please enter a valid email address.');

    if (!nameIsValid || !emailIsValid) {
        (nameIsValid ? emailInput : nameInput).focus();
        return false;
    }

    return true;
}

[nameInput, emailInput].forEach((input) => {
    input.addEventListener('input', () => {
        if (input.getAttribute('aria-invalid') === 'true') {
            setFieldError(input, '');
        }
    });
});

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    clearErrors();

    if (!validate()) {
        return;
    }

    const submitButton = form.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: new FormData(form),
        });

        if (response.status === 422) {
            const { errors } = await response.json();

            if (errors?.name) {
                setFieldError(nameInput, errors.name[0]);
            }
            if (errors?.email) {
                setFieldError(emailInput, errors.email[0]);
            }

            return;
        }

        if (!response.ok) {
            throw new Error('Signup request failed.');
        }

        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({event: "generate_lead", plan: "starter"});
        form.hidden = true;
        success.classList.add('show');
    } catch {
        formError.textContent = 'Something went wrong. Please try again.';
        formError.hidden = false;
    } finally {
        submitButton.disabled = false;
    }
});
