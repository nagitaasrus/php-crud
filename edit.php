<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require 'koneksi.php';

$id = (int) $_GET['id'];

if (isset($_POST['update'])) {
    $judul  = $conn->real_escape_string($_POST['judul']);
    $isi    = $conn->real_escape_string($_POST['isi']);
    $gambar = $conn->real_escape_string($_POST['gambar']);

    $conn->query("UPDATE artikel SET judul='$judul', isi='$isi', gambar='$gambar' WHERE id=$id");
    header("Location: index.php");
    exit;
}

$data = $conn->query("SELECT * FROM artikel WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:600px;">
    <h2 class="mb-4">Edit Artikel</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Isi</label>
            <textarea name="isi" rows="4" class="form-control" required><?= htmlspecialchars($data['isi']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama file gambar</label>
            <input type="text" name="gambar" class="form-control" value="<?= htmlspecialchars($data['gambar']) ?>">
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>