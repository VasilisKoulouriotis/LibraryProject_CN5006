<?php
/**
 * Σελίδα εγγραφής νέου χρήστη (μέλους ή βιβλιοθηκονόμου).
 */
require_once 'classes/Auth.php';
require_once 'classes/Database.php';
require_once 'config/config.php';

$errors = [];
$username = '';
$email = '';
$password = '';
$role = ROLE_MEMBER;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = (int)($_POST['role'] ?? 0);
    $regCode = $_POST['regCode'] ?? '';

    $db = new Database();
    $auth = new Auth($db->getConnection());
    $errors = $auth->register($username, $email, $password, $role, $regCode);

    // Αν είναι επιτυχής η εγγραφή, ανακατεύθυνση στη σελίδα login
    if (empty($errors)) {
        header('Location: login.php?registered=1');
        exit;
    }
}
?>
<!-- Σελίδα εγγραφής νέου χρήστη -->
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<main class="form-page">
    <h1>Εγγραφή</h1>

    <?php if (!empty($errors)): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="register.php" id="registerForm" novalidate>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password">

        <label for="role">Ρόλος</label>
        <select id="role" name="role">
            <option value="<?= ROLE_MEMBER ?>" <?= $role === ROLE_MEMBER ? 'selected' : '' ?>>Μέλος</option>
            <option value="<?= ROLE_LIBRARIAN ?>" <?= $role === ROLE_LIBRARIAN ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
        </select>

        <label for="regCode">Κωδικός εγγραφής</label>
        <input type="text" id="regCode" name="regCode">

        <button type="submit">Εγγραφή</button>
    </form>

    <p>Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
    <p><a href="index.php">← Αρχική σελίδα</a></p>
</main>
<script src="assets/js/validation.js"></script>
</body>
</html>