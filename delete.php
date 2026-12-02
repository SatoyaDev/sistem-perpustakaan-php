<?php
require_once 'auth.php';
require_once 'models/Buku.php';
wajibRole(['admin']);

$id = (int) ($_GET['id'] ?? 0);

if ($id >0) {
    $bukuModel = new Buku();
    $bukuModel->delete($id);
}

header ("Location: index.php");
exit;

?>