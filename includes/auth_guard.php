<?php
/**
 * Έλεγχος πρόσβασης (RBAC).
 * Κάθε προστατευμένη σελίδα φορτώνει αυτό το αρχείο και καλεί
 * τη requireLogin() ή τη requireRole().
 */
 
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/session.php';

/**
 * Επιτρέπει πρόσβαση μόνο σε συνδεδεμένους χρήστες.
 * Αν δεν υπάρχει ενεργό session, ανακατευθύνει στη σελίδα σύνδεσης.
 *
 * @return void
 */
function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . APP_PATH . 'login.php');
        exit();
    }
}

/**
 * Επιτρέπει πρόσβαση μόνο σε χρήστες με τον συγκεκριμένο ρόλο.
 * Σε κάθε άλλη περίπτωση επιστρέφει HTTP 403 και «Forbidden Action».
 *
 * @param int $role ROLE_MEMBER ή ROLE_LIBRARIAN
 * @return void
 */
function requireRole(int $role): void {
    requireLogin();
    if ($_SESSION['role_id'] !== $role) {
        http_response_code(403);
        echo '<h1>Forbidden Action</h1>';
        echo '<p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>';
        echo '<p><a href="' . APP_PATH . 'dashboard.php">Επιστροφή στο dashboard</a></p>';
        exit();
    }
}
?>
