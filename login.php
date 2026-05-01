<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['role'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? 'admin.php' : 'index.php'));
    exit;
}

$error = '';
if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password=MD5('$password')"));
    if ($r) {
        $_SESSION['username'] = $r['username'];
        $_SESSION['role'] = $r['role'];
        header("Location: " . ($r['role'] == 'admin' ? 'admin.php' : 'index.php'));
        exit;
    }
    $error = "Username atau Password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">
        <div class="card p-4 shadow-sm" style="width:350px">
            <h5 class="fw-bold mb-1">Audio & Earphone Store</h5>
            <p class="text-muted small mb-3">Silahkan Login</p>
            <?php if($error): ?>
                <div class="alert alert-danger py-2 small"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-2">
                    <label class="small fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control form-control-sm" required>
                </div>
                <button class="btn btn-danger btn-sm w-100">Login</button>
            </form>
        </div>
    </body>
</html>

 