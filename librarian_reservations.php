<?php
// Κρατήσεις βιβλίων (βιβλιοθηκονόμος)

require_once 'includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Κρατήσεις | Δημοτική Βιβλιοθήκη';
require 'includes/header.php';
?>
<h1>Κρατήσεις βιβλίων</h1>
<p>Εδώ θα εμφανίζονται οι κρατήσεις των βιβλίων.</p>
<?php require 'includes/footer.php'; ?>