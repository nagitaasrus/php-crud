<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = md5($_POST['password'] ?? '');

    // Prepared statement: mencegah SQL injection
    $stmt = $conn->prepare("SELECT username FROM user WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $hasil = $stmt->get_result();
    $row = $hasil->fetch_array(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();

    if ($row) {
        session_regenerate_id(true);
        $_SESSION['username'] = $row['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Daily Journal Nagita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --sage: #d9e6d3; --sage-dark: #5d7d5b; --cream: #fdfaf7; --ink: #3a3531; --muted: #7a726b; }
        body { background: var(--cream); color: var(--ink); font-family: "Segoe UI", system-ui, sans-serif; min-height: 100vh; display: flex; align-items: center; }
        .login-card { border: none; border-radius: 1.5rem; box-shadow: 0 12px 30px rgba(46,42,38,.12); background: #fff; }
        .login-head { background: var(--sage); border-radius: 1.5rem 1.5rem 0 0; }
        .btn-sage { background: var(--sage-dark); border: none; color: #fff; }
        .btn-sage:hover { background: #4b6a49; color: #fff; }
        .brand { color: var(--sage-dark); font-weight: 700; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-10 col-md-6 col-lg-4">
            <div class="card login-card">
                <div class="login-head text-center p-4">
                    <h1 class="h4 brand mb-1">Daily Journal Nagita</h1>
                    <p class="small text-secondary mb-0">Silakan login untuk melanjutkan</p>
                </div>
                <div class="card-body p-4">
                    <?php if ($error !== ""): ?>
                        <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="POST" action="login.php">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-sage w-100 py-2">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
