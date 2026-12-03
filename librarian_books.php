<?php
// Κατάλογος βιβλίων (βιβλιοθηκονόμος)

require_once 'includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Κατάλογος | Δημοτική Βιβλιοθήκη';
require 'includes/header.php';
?>
<h1>Κατάλογος βιβλίων</h1>
<p>Εδώ θα εμφανίζεται ο κατάλογος των βιβλίων.</p>
<?php require 'includes/footer.php'; ?>