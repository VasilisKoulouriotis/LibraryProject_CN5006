<?php
/**
 * Δημόσια αρχική σελίδα: πληροφορίες, ωράριο και χάρτης της βιβλιοθήκης.
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/session.php';

$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>
    <!-- Leaflet (εξωτερική βιβλιοθήκη για τον χάρτη) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <h1>Δημοτική Βιβλιοθήκη Μεγάρων</h1>
    <p class="tagline">Αναζητήστε, κρατήστε και δανειστείτε βιβλία εύκολα.</p>
    <nav>
        <?php if ($isLoggedIn): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Αποσύνδεση</a>
        <?php else: ?>
            <a href="login.php">Σύνδεση</a>
            <a href="register.php">Εγγραφή</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <section>
        <h2>Σχετικά με εμάς</h2>
        <p>Η Δημοτική Βιβλιοθήκη Μεγάρων προσφέρει σε όλους τους δημότες πρόσβαση σε βιβλία
           λογοτεχνίας, επιστήμης, παιδικά και σχολικά βιβλία. Τα εγγεγραμμένα μέλη μπορούν
           να αναζητούν βιβλία στον κατάλογο, να κάνουν κρατήσεις και να βλέπουν τους δανεισμούς τους.
        </p>
        
        <div class="gallery">
            <img src="pictures/library1.jpg" alt="Η είσοδος της Δημοτικής Βιβλιοθήκης Μεγάρων">
            <img src="pictures/library2.jpg" alt="Η Δημοτική Βιβλιοθήκη Μεγάρων">
        </div>
    </section>

    <section>
        <h2>Ωράριο & Επικοινωνία</h2>
        <table class="hours">
            <tr><td>Δευτέρα – Παρασκευή</td><td>08:00 – 20:00</td></tr>
            <tr><td>Σάββατο</td><td>09:00 – 14:00</td></tr>
            <tr><td>Κυριακή</td><td>Κλειστά</td></tr>
        </table>
        <p>
            <strong>Διεύθυνση:</strong> Κ. Σχοινά 2, Μέγαρα<br>
            <strong>Τηλέφωνο:</strong> <a href="tel:+302296320313">2296 320313</a>
        </p>
    </section>

    <section>
        <h2>Πού θα μας βρείτε</h2>
        <div id="map"></div>
    </section>
</main>

<footer>
    <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="assets/js/map.js"></script>
</body>
</html>