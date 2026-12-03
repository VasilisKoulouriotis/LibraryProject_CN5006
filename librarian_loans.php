<?php
// Δανεισμένα βιβλία (βιβλιοθηκονόμος)

require_once 'includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Δανεισμένα | Δημοτική Βιβλιοθήκη';
require 'includes/header.php';
?>
<h1>Δανεισμένα βιβλία</h1>
<p>Εδώ θα εμφανίζεται ο κατάλογος των δανεισμένων βιβλίων.</p>
<?php require 'includes/footer.php'; ?>