<?php
require_once 'config/database.php';

class UserController {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function register($full_name, $email, $password) {
        // checking mail
        $query = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return "Email already exists!";
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        //new user
        $query = "INSERT INTO users (full_name, email, password) VALUES (:full_name, :email, :password)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);

        if ($stmt->execute()) {
            return "Registration successful!";
        } else {
            return "Failed to register user.";
        }
    }
    
public function login($email, $password) {
    $query = "SELECT * FROM users WHERE email = :email";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        return "Invalid email or password!";
    }

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "Adminin parolu: ".$user['password'];

    // veryfing password
    if (!password_verify($password, $user['password'])) {
        return "Invalid email or password!";
    }

    $_SESSION['user'] = [
        'id' => $user['id'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];

    return "Login successful!";
}

}
