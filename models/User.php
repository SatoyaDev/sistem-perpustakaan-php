<?php
class User {
    private PDO $db;

    public function __construct(PDO $conn) {
        $this->db = $conn;
    }

    public function isUsernameTaken (string $username): bool {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch() !== false;
    }

    public function register (string $username, string $password, string $namaLengkap, string $role = 'anggota'): bool {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?,?,?,?)");
        return $stmt->execute([$username, $hashedPassword, $namaLengkap, $role]);
    }
}
?>