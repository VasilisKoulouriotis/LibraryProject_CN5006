<?php
// Δανεισμένα βιβλία (μέλος)

require_once 'includes/auth_guard.php';
requireRole(ROLE_MEMBER);

$pageTitle = 'Δανεισμένα | Δημοτική Βιβλιοθήκη';
require 'includes/header.php';
?>
<h1>Τα δανεισμένα μου βιβλία</h1>
<p>Εδώ θα εμφανίζεται ο κατάλογος των δανεισμένων βιβλίων.</p>
<?php require 'includes/footer.php'; ?>