<?php
/**
 * Ασφαλής εκκίνηση του session.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Επιστρέφει το CSRF token του session και το δημιουργεί την πρώτη φορά.
 * Το token μπαίνει σε κρυφό πεδίο κάθε φόρμας.
 * @return string
 */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Ελέγχει ότι το token που ήρθε με τη φόρμα ταιριάζει με αυτό του session.
 * @param string|null $token Το token από το κρυφό πεδίο της φόρμας
 * @return bool
 */
function verifyCsrfToken(?string $token): bool {
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
