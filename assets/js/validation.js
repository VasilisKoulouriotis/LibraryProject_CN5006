/**
 * Έλεγχος των φορμών εγγραφής και σύνδεσης στον browser.
 * Οι κανόνες είναι ίδιοι με αυτούς της PHP (Auth.php). Ο έλεγχος με
 * JavaScript βοηθά τον χρήστη, αλλά δεν είναι μέτρο ασφαλείας: ο server
 * ελέγχει ξανά όλα τα πεδία, και ο κωδικός εγγραφής ελέγχεται μόνο εκεί.
 */

/** Μορφή email: κάτι@κάτι.κάτι */
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

/**
 * Ελέγχει το email: υποχρεωτικό και σε σωστή μορφή.
 * @param {string} value
 * @returns {string} Μήνυμα λάθους ή κενό αν η τιμή είναι σωστή
 */
function checkEmail(value) {
    if (value.trim() === '') {
        return 'Το email είναι υποχρεωτικό.';
    }
    if (!EMAIL_PATTERN.test(value.trim())) {
        return 'Το email δεν είναι έγκυρο.';
    }
    return '';
}

/**
 * Ένας κανόνας για κάθε πεδίο κάθε φόρμας.
 * Κάθε κανόνας επιστρέφει το μήνυμα λάθους ή κενό αν η τιμή είναι σωστή.
 */
const rules = {
    registerForm: {
        username: function (value) {
            return value.trim() === '' ? 'Το username είναι υποχρεωτικό.' : '';
        },
        email: checkEmail,
        password: function (value) {
            return value.length < 8 ? 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.' : '';
        },
        regCode: function (value) {
            return value.trim() === '' ? 'Ο κωδικός εγγραφής είναι υποχρεωτικός.' : '';
        }
    },
    loginForm: {
        email: checkEmail,
        password: function (value) {
            return value === '' ? 'Ο κωδικός είναι υποχρεωτικός.' : '';
        }
    }
};

/**
 * Ελέγχει ένα πεδίο και εμφανίζει ή σβήνει το μήνυμα λάθους κάτω από αυτό.
 * Το πεδίο με λάθος σημειώνεται με aria-invalid="true".
 * @param {HTMLFormElement} form
 * @param {HTMLElement} field
 * @returns {boolean} true αν το πεδίο είναι σωστό
 */
function validateField(form, field) {
    const rule = rules[form.id][field.name];
    if (!rule) {
        return true;    // πεδίο χωρίς κανόνα (π.χ. ρόλος, κουμπί)
    }

    const message = rule(field.value);
    const errorId = field.id + '-error';
    let errorElement = document.getElementById(errorId);

    if (message !== '') {
        if (!errorElement) {
            errorElement = document.createElement('span');
            errorElement.id = errorId;
            errorElement.className = 'field-error';
            field.after(errorElement);
        }
        errorElement.textContent = message;
        field.setAttribute('aria-invalid', 'true');
        field.setAttribute('aria-describedby', errorId);
        return false;
    }

    if (errorElement) {
        errorElement.remove();
    }
    field.removeAttribute('aria-invalid');
    field.removeAttribute('aria-describedby');
    return true;
}

/**
 * Συνδέει τον έλεγχο με μια φόρμα:
 * - blur: έλεγχος μόλις ο χρήστης φύγει από ένα πεδίο,
 * - input: το μήνυμα σβήνει μόλις ο χρήστης διορθώσει το πεδίο,
 * - submit: αν υπάρχει λάθος, η φόρμα δεν στέλνεται και ο κέρσορας
 *   πηγαίνει στο πρώτο λάθος πεδίο.
 * @param {HTMLFormElement|null} form
 */
function setupForm(form) {
    if (!form) {
        return;     // η φόρμα δεν υπάρχει σε αυτή τη σελίδα
    }

    Array.from(form.elements).forEach(function (field) {
        field.addEventListener('blur', function () {
            validateField(form, field);
        });
        field.addEventListener('input', function () {
            if (field.getAttribute('aria-invalid') === 'true') {
                validateField(form, field);
            }
        });
    });

    form.addEventListener('submit', function (event) {
        let ok = true;
        Array.from(form.elements).forEach(function (field) {
            if (!validateField(form, field)) {
                ok = false;
            }
        });

        if (!ok) {
            event.preventDefault();     // η φόρμα δεν φεύγει για τον server
            const first = form.querySelector('[aria-invalid="true"]');
            if (first) {
                first.focus();
            }
        }
    });
}

setupForm(document.getElementById('registerForm'));
setupForm(document.getElementById('loginForm'));
