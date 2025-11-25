<?php
include 'config/koneksi.php';
include 'model/database.php';

$db = new Database($pdo);
if (!isset($_GET['id'])) {
    die("Parameter ID tidak ditemukan!");
}
$id = $_GET['id'];
$db->delete($id);
?>