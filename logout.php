<?php
/**
 * Αποσύνδεση χρήστη και επιστροφή στη δημόσια σελίδα.
 */
session_start();

require_once 'config/config.php';
require_once 'classes/Auth.php';
require_once 'classes/Database.php';

$db = new Database();
$auth = new Auth($db->getConnection());
$auth->logout();

header('Location: index.php');
exit;
?>