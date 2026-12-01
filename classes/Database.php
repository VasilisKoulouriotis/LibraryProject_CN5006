<?php

// Κλάση για τη διαχείριση της σύνδεσης με τη βάση δεδομένων MySQL μέσω PDO
class Database {
    private string $host = DB_HOST;
    private string $user = DB_USER;
    private string $pass = DB_PASS;
    private string $dbname = DB_NAME;
    private string $charset = DB_CHARSET;
    private ?PDO $conn;

    // Κατασκευαστής που καλεί τη μέθοδο σύνδεσης με τη βάση δεδομένων
    public function __construct() {
        $this->connect();
    }

    // Μέθοδος για τη σύνδεση με τη βάση δεδομένων μέσω PDO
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

    // Μέθοδος για την επιστροφή της τρέχουσας σύνδεσης με τη βάση δεδομένων ή null αν δεν υπάρχει σύνδεση
    public function getConnection() {
        return $this->conn;
    }
}
?>