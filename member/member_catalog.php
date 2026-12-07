<?php
/**
 * Κατάλογος βιβλίων (μέλος). Placeholder, υλοποιείται στο Β΄ Μέρος.
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_MEMBER);

$pageTitle = 'Κατάλογος | Δημοτική Βιβλιοθήκη';
require __DIR__ . '/../includes/header.php';
?>
<h1>Κατάλογος βιβλίων</h1>
<p>Εδώ θα εμφανίζεται ο κατάλογος των βιβλίων.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>