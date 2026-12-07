<?php
/**
 * Οι δανεισμοί μου (μέλος). Placeholder, υλοποιείται στο Β΄ Μέρος.
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_MEMBER);

$pageTitle = 'Οι δανεισμοί μου | Δημοτική Βιβλιοθήκη';
require __DIR__ . '/../includes/header.php';
?>
<h1>Οι δανεισμοί μου</h1>
<p>Εδώ θα εμφανίζεται ο κατάλογος των δανεισμένων βιβλίων.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>