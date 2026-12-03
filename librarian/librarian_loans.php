<?php
// Δανεισμένα βιβλία (βιβλιοθηκονόμος)

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Δανεισμένα | Δημοτική Βιβλιοθήκη';
require __DIR__ . '/../includes/header.php';
?>
<h1>Δανεισμένα βιβλία</h1>
<p>Εδώ θα εμφανίζεται ο κατάλογος των δανεισμένων βιβλίων.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>