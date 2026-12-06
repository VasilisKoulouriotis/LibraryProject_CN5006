// Έλεγχος εγκυρότητας email και αν έχει σωστή μορφή
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Εμφάνιση μηνυμάτων σφάλματος πάνω από τη φόρμα
function showError(form, errors) {
    // Σβήνουμε μηνύματα προηγούμενων προσπαθειών
    const old = document.querySelector('.js-errors');
    if (old) {
        old.remove();
    }

    if (errors.length === 0) {
        return;
    }

    const errorList = document.createElement('ul');
    errorList.className = 'errors js-errors';
    errors.forEach(function (message) {
        const listItem = document.createElement('li');
        listItem.textContent = message;
        errorList.appendChild(listItem);
    });
    form.before(errorList);
}

// ---------- Φόρμα εγγραφής ----------
const registerForm = document.getElementById('registerForm');
 
if (registerForm) {
    registerForm.addEventListener('submit', function (event) {
        const errors = [];
        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const regCode = document.getElementById('regCode').value.trim();
 
        if (username === '') {
            errors.push('Το username είναι υποχρεωτικό.');
        }
        if (email === '') {
            errors.push('Το email είναι υποχρεωτικό.');
        } else if (!isValidEmail(email)) {
            errors.push('Το email δεν είναι έγκυρο.');
        }
        if (password.length < 8) {
            errors.push('Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.');
        }
        if (regCode === '') {
            errors.push('Ο κωδικός εγγραφής είναι υποχρεωτικός.');
        }
 
        // Αν υπάρχουν λάθη, η φόρμα ΔΕΝ στέλνεται στον server
        if (errors.length > 0) {
            event.preventDefault();
        }
        showError(registerForm, errors);
    });
}

// ---------- Φόρμα σύνδεσης ----------
const loginForm = document.getElementById('loginForm');
 
if (loginForm) {
    loginForm.addEventListener('submit', function (event) {
        const errors = [];
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
 
        if (email === '') {
            errors.push('Το email είναι υποχρεωτικό.');
        } else if (!isValidEmail(email)) {
            errors.push('Το email δεν είναι έγκυρο.');
        }
        if (password === '') {
            errors.push('Ο κωδικός είναι υποχρεωτικός.');
        }
 
        if (errors.length > 0) {
            event.preventDefault();
        }
        showError(loginForm, errors);
    });
}