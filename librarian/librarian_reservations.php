<?php
/**
 * Κρατήσεις μελών (βιβλιοθηκονόμος). Placeholder, υλοποιείται στο Β΄ Μέρος.
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Κρατήσεις μελών | Δημοτική Βιβλιοθήκη';
require __DIR__ . '/../includes/header.php';
?>
<h1>Κρατήσεις μελών</h1>
<p>Εδώ θα εμφανίζονται οι κρατήσεις των βιβλίων.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>