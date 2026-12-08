<?php
/**
 * Κοινό dashboard για μέλη και βιβλιοθηκονόμους (μόνο για συνδεδεμένους).
 */

require_once __DIR__ . '/includes/auth_guard.php';
requireLogin();

$pageTitle = 'Dashboard | Δημοτική Βιβλιοθήκη';
$roleName = ($_SESSION['role_id'] === ROLE_LIBRARIAN) ? 'Βιβλιοθηκονόμος' : 'Μέλος';

require __DIR__ . '/includes/header.php';
?>
<h1>Dashboard</h1>
<p>Είστε συνδεδεμένος ως <strong><?= htmlspecialchars($roleName) ?></strong>. Επιλέξτε μια λειτουργία από το μενού.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>