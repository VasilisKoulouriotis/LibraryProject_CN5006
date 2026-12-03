// Συντεταγμένες της βιβλιοθήκης (γεωγραφικό πλάτος, μήκος)
const libraryLat = 37.996166907168295;
const libraryLng = 23.34155917167664;

// Αρχικοποίηση του χάρτη
const map = L.map('map').setView([libraryLat, libraryLng], 16);

// Προσθήκη πλακιδίων χάρτη
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Προσθήκη δείκτη για τη βιβλιοθήκη με μήνυμα
L.marker([libraryLat, libraryLng])
    .addTo(map)
    .bindPopup('<strong>Δημοτική Βιβλιοθήκη</strong><br>Οδός: Κ.Σχοινα 2, Πόλη: Μέγαρα')
    .openPopup();