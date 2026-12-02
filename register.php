<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit ();
}

require_once 'config/Database.php';
require_once 'models/User.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username       = trim($_POST['username'] ?? '');
    $password       = $_POST['password'] ?? '';
    $namaLengkap    = trim($_POST['nama_lengkap'] ?? '');

    if (empty($username) || empty($password) || empty($namaLengkap)) {
        $error = "Semua Kolom Wajib Diisi!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal terdiri dari 6 karakter!";
    } else {
        $database = new Database();
        $db = $database->getConnection();
        $userModel = new User($db);

        if ($userModel->isUsernameTaken($username)) {
            $error = "Username sudah digunakan, pilih username lain !";
        } else {
            if ($userModel->register($username, $password, $namaLengkap, 'anggota')) {
                header ("Location: login.php?pesan=registrasi_berhasil");
                exit();
            }else {
                $error = "Gagal mendaftar. Silahkan coba lagi.";
            }
        }
    }

}
require_once 'views/register_view.php';
?>