<?php
require "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $pass     = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password, role)
            VALUES ('$username', '$email', '$pass', 'user')";

    if (mysqli_query($koneksi, $sql)) {
        $success = "User berhasil dibuat! <a href='login.php' class='btn'>Login</a>";
    } else {
        $error = "Gagal membuat user: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Register User</h2>

    <?php if (isset($success)): ?>
        <p class="alert alert-success"><?= $success; ?></p>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <p class="alert alert-error"><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" class="btn">Daftar</button>
    </form>

    <br>
    <a href="login.php" class="btn">Kembali</a>
</div>

</body>
</html>
