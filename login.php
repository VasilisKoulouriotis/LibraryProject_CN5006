<?php
/**
 * Σελίδα σύνδεσης χρήστη με email και κωδικό.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/includes/session.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Έλεγχος CSRF token πριν από οποιαδήποτε επεξεργασία
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = "Η φόρμα έληξε. Παρακαλώ δοκιμάστε ξανά.";
    } else {
        $db = new Database();
        $auth = new Auth($db->getConnection());
        $errors = $auth->login($email, $password);
    }

    if (empty($errors)) {
        header('Location: dashboard.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<main class="form-page">
    <h1>Σύνδεση</h1>

    <?php if (isset($_GET['registered'])): ?>
        <p class="success">Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.</p>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="login.php" id="loginForm" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>"
               required autocomplete="email">

        <label for="password">Κωδικός</label>
        <input type="password" id="password" name="password"
               required autocomplete="current-password">

        <button type="submit">Σύνδεση</button>
    </form>

    <p>Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφή</a></p>
    <p><a href="index.php">← Αρχική σελίδα</a></p>
</main>
<script src="assets/js/validation.js"></script>
</body>
</html>