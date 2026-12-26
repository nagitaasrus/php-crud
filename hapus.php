<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require 'koneksi.php';

$id = (int) $_GET['id'];
$conn->query("DELETE FROM artikel WHERE id=$id");
header("Location: index.php");
exit;