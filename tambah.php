<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require 'koneksi.php';

if (isset($_POST['simpan'])) {
    $judul  = $conn->real_escape_string($_POST['judul']);
    $isi    = $conn->real_escape_string($_POST['isi']);
    $gambar = $conn->real_escape_string($_POST['gambar']);

    $conn->query("INSERT INTO artikel (judul, isi, gambar) VALUES ('$judul', '$isi', '$gambar')");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:600px;">
    <h2 class="mb-4">Tambah Artikel</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Isi</label>
            <textarea name="isi" rows="4" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama file gambar (contoh: belajar.jpeg)</label>
            <input type="text" name="gambar" class="form-control">
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>