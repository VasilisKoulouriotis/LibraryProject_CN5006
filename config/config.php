<?php
/**
 * Ρυθμίσεις της εφαρμογής Δημοτικής Βιβλιοθήκης.
 * Περιέχει τα στοιχεία σύνδεσης με τη βάση library,τους ρόλους χρηστών και τους κωδικούς εγγραφής.
 */

// Στοιχεία σύνδεσης με τη βάση δεδομένων
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library');
define('DB_CHARSET', 'utf8mb4');

// Ρόλοι χρηστών
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

// Κωδικοί εγγραφή χρηστών
define('REG_CODE_MEMBER', 'MEMB2026');
define('REG_CODE_LIBRARIAN', 'LIBR2026');

// Διαδρομή της εφαρμογής στον server 
define('APP_PATH', '/prototype/');
?>