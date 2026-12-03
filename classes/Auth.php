<?php
// Διαχείριση αυθεντικοποίησης χρηστών και ελέγχου πρόσβασης
class Auth {
    private PDO $conn;

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    // Εγγράφει νέο χρήστη στη βάση δεδομένων. Μηνύματα σφάλματος σε πίνακα αν ο πίνακας είναι άδειος, τότε πέτυχε η εγγραφή
    public function register(string $username, string $email, string $password, int $role, string $regCode) : array {
        $errors = [];

        // Αφαιρώ κενά από την αρχή και το τέλος
        $username = trim($username);
        $email = trim($email);
        $regCode = trim($regCode);

        // ΕΛΕΓΧΟΣ ΤΩΝ ΣΤΟΙΧΕΙΩΝ ΕΙΣΟΔΟΥ

        // 1. Κενά πεδία
        if (empty($username)) {
            $errors[] = "Το username είναι υποχρεωτικό.";
        }
        if (empty($email)) {
            $errors[] = "Το email είναι υποχρεωτικό.";
        }
        if (empty($password)) {
            $errors[] = "Ο κωδικός είναι υποχρεωτικός.";
        }

        // 2. Σωστή μορφή email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Το email δεν είναι έγκυρο.";
        }

        // 3. Το password να είναι τουλάχιστον 8 χαρακτήρες
        if ($password !== '' && strlen($password) < 8) {
            $errors[] = "Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.";
        }

        // 4. Ο κωδικός εγγραφής πρέπει να ταιριάζει με τον ρόλο
        if ($role === ROLE_MEMBER) {
            if ($regCode !== REG_CODE_MEMBER) {
                $errors[] = "Λάθος κωδικός εγγραφής.";
            }
        } elseif ($role === ROLE_LIBRARIAN) {
            if ($regCode !== REG_CODE_LIBRARIAN) {
                $errors[] = "Λάθος κωδικός εγγραφής.";
            }
        } else {
            $errors[] = "Μη έγκυρος ρόλος.";
        }

        // Αν βρέθηκε έστω ένα λάθος, σταματάμε εδώ
        if (!empty($errors)) {
            return $errors;
        }

        // ΕΛΕΓΧΟΣ ΣΤΗΝ ΒΑΣΗ ΔΕΔΟΜΕΝΩΝ

        // Έλεγχος αν το username υπάρχει ήδη
        $stmt = $this->conn->prepare("SELECT user_id FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        if ($stmt->fetch()) {
            $errors[] = "Το username υπάρχει ήδη.";
        }

        // Έλεγχος αν το email υπάρχει ήδη
        $stmt = $this->conn->prepare("SELECT email FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = "Το email υπάρχει ήδη.";
        }

        if (!empty($errors)) {
            return $errors;
        }
        
        // ΑΠΟΘΗΚΕΥΣΗ ΣΤΗ ΒΑΣΗ

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (username, email, password_hash, role_id) VALUES (:username, :email, :password_hash, :role_id)");
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password_hash' => $hash,
            'role_id' => $role
        ]);

        return $errors;
    }

    public function login(string $email, string $password) : array {
        $errors = [];

        $email = trim($email);

        // 1. Έλεγχος των πεδίων αν είναι συμπληρωμένα και με σωστή μορφή
        if (empty($email)) {
            $errors[] = "Το email είναι υποχρεωτικό.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Το email δεν είναι έγκυρο.";
        }
        if (empty($password)) {
            $errors[] = "Ο κωδικός είναι υποχρεωτικός.";
        }

        if (!empty($errors)) {
            return $errors;
        }

        // 2. Βρίσκουμε τον χρήστη με το email
        $stmt = $this->conn->prepare("SELECT user_id, username, password_hash, role_id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        // 3. Έλεγχος αν βρέθηκε χρήστης και αν ο κωδικός είναι σωστός
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = "Λάθος email ή κωδικός.";
            return $errors;
        }

        // 4. Δημιουργία session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = $user['role_id'];

        return $errors;
    }

    public function logout() : void {
        $_SESSION = [];
        session_destroy();
    }
}
?>