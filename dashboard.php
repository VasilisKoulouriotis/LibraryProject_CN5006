<?php
/**
 * Κοινό dashboard για μέλη και βιβλιοθηκονόμους (μόνο για συνδεδεμένους).
 */

require_once 'includes/auth_guard.php';
requireLogin();

$pageTitle = 'Dashboard | Δημοτική Βιβλιοθήκη';
$roleName = ($_SESSION['role_id'] === ROLE_LIBRARIAN) ? 'Βιβλιοθηκονόμος' : 'Μέλος';

require 'includes/header.php';
?>
<h1>Dashboard</h1>
<p>Είστε συνδεδεμένος ως <strong><?= $roleName ?></strong>. Επιλέξτε μια λειτουργία από το μενού.</p>
<?php require 'includes/footer.php'; ?>