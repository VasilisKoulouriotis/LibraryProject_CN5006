<?php
// Μενού πλοήγησης: διαφορετικές επιλογές ανάλογα με τον ρόλο.
?>
<nav class="main-nav">
    <span>Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username']) ?></span>
    <a href="dashboard.php">Αρχική</a>

    <?php if ($_SESSION['role_id'] === ROLE_MEMBER): ?>
        <a href="member_catalog.php">Κατάλογος</a>
        <a href="member_reservations.php">Οι κρατήσεις μου</a>
        <a href="member_loans.php">Οι δανεισμοί μου</a>
    <?php elseif ($_SESSION['role_id'] === ROLE_LIBRARIAN): ?>
        <a href="librarian_books.php">Διαχείριση βιβλίων</a>
        <a href="librarian_reservations.php">Κρατήσεις μελών</a>
        <a href="librarian_loans.php">Δανεισμοί & επιστροφές</a>
    <?php endif; ?>

    <a href="logout.php">Αποσύνδεση</a>
</nav>