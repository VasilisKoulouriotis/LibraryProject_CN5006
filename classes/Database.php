<?php

/**
 * Κλάση για τη σύνδεση με τη βάση δεδομένων MySQL/MariaDB μέσω PDO.
 * Τα στοιχεία σύνδεσης έρχονται από το config/config.php.
 */
class Database {
    private string $host = DB_HOST;
    private string $user = DB_USER;
    private string $pass = DB_PASS;
    private string $dbname = DB_NAME;
    private string $charset = DB_CHARSET;
    private ?PDO $conn;

    /**
     * Δημιουργεί το αντικείμενο και ανοίγει αμέσως τη σύνδεση με τη βάση.
     */
    public function __construct() {
        $this->connect();
    }

    /**
     * Ανοίγει τη σύνδεση PDO με ERRMODE_EXCEPTION.
     * Σε αποτυχία καταγράφει το σφάλμα στο log και εμφανίζει
     * γενικό μήνυμα χωρίς τεχνικές λεπτομέρειες.
     *
     * @return void
     */
    private function connect() {
        $this->conn = null;
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            $this->conn = new PDO($dsn, $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log('DB connection error: ' . $e->getMessage());
            die('Σφάλμα σύνδεσης με τη βάση. Δοκιμάστε αργότερα.');
        }
    }

    /**
     * Επιστρέφει τη σύνδεση PDO για χρήση από άλλες κλάσεις και σελίδες.
     *
     * @return PDO
     */
    public function getConnection() {
        return $this->conn;
    }
}
?>