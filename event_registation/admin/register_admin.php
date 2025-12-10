<?php
require 'config.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $pass     = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password, role)
            VALUES ('$username', '$email', '$pass', 'admin')";

    mysqli_query($koneksi, $sql);

    echo "Admin berhasil dibuat! <a href='login.php'>Login</a>";
}
?>

<h2>Register Admin</h2>

<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Buat Admin</button>
</form>
