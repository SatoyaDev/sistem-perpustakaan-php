<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function wajibLogin () {
    if (!isset ($_SESSION['login']) || $_SESSION['login'] !== true) {
        header("Location: login.php?pesan=belum_login");
        exit();
    }
}

function wajibRole (array $roleYangDiizinkan) {
    wajibLogin();

    if (!in_array($_SESSION['role'], $roleYangDiizinkan, true)) {
        http_response_code(403);
        echo "<h1> 403 - Akses Ditolak </h1>";
        echo "<p> Anda tidak memiliki hak akses untuk membuka halaman ini. </p>";
        echo "<a href='index.php'> Kembali Ke Beranda </a>";
        exit();
    }
}
?>