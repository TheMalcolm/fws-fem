import axios from 'axios';

const contactModal = document.getElementById('contact-modal');

document.querySelectorAll('[data-open-contact-modal]').forEach(button => {
    button.addEventListener('click', () => contactModal?.showModal());
});

document.querySelectorAll('dialog').forEach(dialog => {
    dialog.addEventListener('click', e => {
        if (e.target === dialog) {
            dialog.close();
        }
    });
});

const contactForm = document.getElementById('contactForm');
const submitButton = document.getElementById('submitButton');
const formStatus = document.getElementById('contactFormStatus');

contactForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (submitButton.disabled) return;

    submitButton.disabled = true;

    try {
        const { data } = await axios.post(
            contactForm.action,
            new FormData(contactForm),
            {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                timeout: 15000,
            }
        );

        if (!data.success) {
            throw new Error('Sikertelen küldés');
        }

        contactForm.reset();

        showStatus(
            'Köszönjük megkeresését! Hamarosan felvesszük Önnel a kapcsolatot.',
            true
        );

    } catch (error) {
        const status = error.response?.status;

        switch (status) {
            case 422:
                showValidationErrors(error.response.data.errors);
                showStatus('Kérjük, ellenőrizze a megadott adatokat.');
                break;

            default:
                showStatus('Az üzenet elküldése sikertelen. Kérjük, próbálja újra később.');
                break;
        }
    } finally {
        submitButton.disabled = false;
    }
})

function clearErrors() {
    formStatus.classList.add('hidden');

    contactForm.querySelectorAll('[data-error]').forEach(element => {
        element.textContent = '';
        element.classList.add('hidden');
    });

    contactForm.querySelectorAll('input, textarea').forEach(element => {
        element.classList.remove('border-red-500');
    });
}

function showValidationErrors(errors = {}) {
    Object.entries(errors).forEach(([field, messages]) => {
        const input = contactForm.elements.namedItem(field);
        const errorElement = contactForm.querySelector(
            `[data-error="${CSS.escape(field)}"]`
        );

        input?.classList?.add('border-red-500');

        if (errorElement) {
            errorElement.textContent = messages[0];
            errorElement.classList.remove('hidden');
        }
    });
}

function showStatus(message, success = false) {
    formStatus.textContent = message;

    formStatus.classList.remove(
        'hidden',
        'text-red-600',
        'text-green-600'
    );

    formStatus.classList.add(
        success ? 'text-green-600' : 'text-red-600'
    );
}