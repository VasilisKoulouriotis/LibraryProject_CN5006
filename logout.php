<?php
/**
 * Αποσύνδεση χρήστη και επιστροφή στη δημόσια σελίδα.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/includes/session.php';

$db = new Database();
$auth = new Auth($db->getConnection());
$auth->logout();

header('Location: index.php');
exit;
?>