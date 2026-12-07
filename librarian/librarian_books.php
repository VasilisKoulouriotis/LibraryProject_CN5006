<?php
/**
 * Διαχείριση βιβλίων (βιβλιοθηκονόμος). Placeholder, υλοποιείται στο Β΄ Μέρος.
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Διαχείριση βιβλίων | Δημοτική Βιβλιοθήκη';
require __DIR__ . '/../includes/header.php';
?>
<h1>Διαχείριση βιβλίων</h1>
<p>Εδώ θα εμφανίζεται ο κατάλογος των βιβλίων.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>