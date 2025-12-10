<?php
require "../config.php";

// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login dan role admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil username, beri default kalau belum ada
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <!-- Panggil CSS global putih-hijau -->
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h2>Dashboard Admin</h2>

    <p>Halo, <?= htmlspecialchars($username); ?>!</p>

    <nav>
        <a href="events.php" class="btn">Kelola Event</a>
        <a href="admin_view_registrations.php" class="btn">Lihat Pendaftar Event</a>
        <a href="../logout.php" class="btn">Logout</a>
    </nav>
</div>

</body>
</html>
