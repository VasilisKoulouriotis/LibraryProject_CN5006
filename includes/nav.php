<?php
/**
 * Μενού πλοήγησης: διαφορετικές επιλογές ανάλογα με τον ρόλο του χρήστη.
 */
?>
<nav class="main-nav">
    <span>Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username']) ?></span>
    <a href="<?= APP_PATH ?>dashboard.php">Αρχική</a>

    <?php if ($_SESSION['role_id'] === ROLE_MEMBER): ?>
        <a href="<?= APP_PATH ?>member/member_catalog.php">Κατάλογος</a>
        <a href="<?= APP_PATH ?>member/member_reservations.php">Οι κρατήσεις μου</a>
        <a href="<?= APP_PATH ?>member/member_loans.php">Οι δανεισμοί μου</a>
    <?php elseif ($_SESSION['role_id'] === ROLE_LIBRARIAN): ?>
        <a href="<?= APP_PATH ?>librarian/librarian_books.php">Διαχείριση βιβλίων</a>
        <a href="<?= APP_PATH ?>librarian/librarian_reservations.php">Κρατήσεις μελών</a>
        <a href="<?= APP_PATH ?>librarian/librarian_loans.php">Δανεισμοί & επιστροφές</a>
    <?php endif; ?>

    <a href="<?= APP_PATH ?>logout.php">Αποσύνδεση</a>
</nav>