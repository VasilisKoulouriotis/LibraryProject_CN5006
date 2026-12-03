<?php
// RBAC - Κάθε προστατευόμενη σελίδα ελέγχει τον ρόλο του χρήστη
 
require_once __DIR__ . '/../config/config.php';
session_start();

function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . APP_PATH . 'login.php');
        exit();
    }
}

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
