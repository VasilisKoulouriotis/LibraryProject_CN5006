<?php
/**
 * Οι κρατήσεις μου (μέλος). Placeholder, υλοποιείται στο Β΄ Μέρος.
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_MEMBER);

$pageTitle = 'Οι κρατήσεις μου | Δημοτική Βιβλιοθήκη';
require __DIR__ . '/../includes/header.php';
?>
<h1>Οι κρατήσεις μου</h1>
<p>Εδώ θα εμφανίζονται οι κρατήσεις των βιβλίων.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>