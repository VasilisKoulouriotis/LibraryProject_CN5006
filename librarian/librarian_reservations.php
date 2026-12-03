<?php
// Κρατήσεις βιβλίων (βιβλιοθηκονόμος)

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Κρατήσεις | Δημοτική Βιβλιοθήκη';
require __DIR__ . '/../includes/header.php';
?>
<h1>Κρατήσεις βιβλίων</h1>
<p>Εδώ θα εμφανίζονται οι κρατήσεις των βιβλίων.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>