<?php
/**
 * Δανεισμοί & επιστροφές (βιβλιοθηκονόμος). Placeholder, υλοποιείται στο Β΄ Μέρος.
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Δανεισμοί & επιστροφές | Δημοτική Βιβλιοθήκη';
require __DIR__ . '/../includes/header.php';
?>
<h1>Δανεισμοί &amp; επιστροφές</h1>
<p>Εδώ θα εμφανίζεται ο κατάλογος των δανεισμένων βιβλίων.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>