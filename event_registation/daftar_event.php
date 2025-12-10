<?php
require "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

// Cek event_id
if (!isset($_GET['event_id'])) {
    die("Event tidak ditemukan.");
}

$event_id = intval($_GET['event_id']);

// Ambil informasi event
$event = mysqli_query($koneksi, "SELECT * FROM events WHERE id=$event_id");
$data_event = mysqli_fetch_assoc($event);

if (!$data_event) {
    die("Event tidak ditemukan.");
}

// Proses submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = $_SESSION['user_id'];
    $username_game = trim($_POST['username_game']);
    $nama_tim = trim($_POST['nama_tim']);
    $nama_kapten = trim($_POST['nama_kapten']);
    $wa_kapten = trim($_POST['wa_kapten']);

    $sql = "INSERT INTO event_registrations
            (user_id, event_id, username_game, nama_tim, nama_kapten, wa_kapten)
            VALUES 
            ('$user_id', '$event_id', '$username_game', '$nama_tim', '$nama_kapten', '$wa_kapten')";

    mysqli_query($koneksi, $sql);

    $success = "Pendaftaran berhasil!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Event: <?= htmlspecialchars($data_event['title']); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Versi modern tambahan khusus halaman daftar event */
        body { background-color: #e8f5e9; font-family: Arial, sans-serif; }
        .container { 
            max-width: 500px; 
            margin: 50px auto; 
            background: #fff; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
        }
        h2 { text-align: center; color: #2e7d32; }
        form label { font-weight: bold; color: #2e7d32; }
        input[type="text"] {
            width: 100%; 
            padding: 10px; 
            margin-top: 5px; 
            margin-bottom: 15px; 
            border: 1px solid #ccc; 
            border-radius: 5px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus {
            border-color: #66bb6a;
            outline: none;
        }
        .btn {
            display: inline-block;
            background-color: #2e7d32;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background-color: #66bb6a;
        }
        .alert-success {
            background-color: #c8e6c9;
            color: #2e7d32;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 15px;
        }
        .back-link { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Event: <?= htmlspecialchars($data_event['title']); ?></h2>

    <?php if (isset($success)): ?>
        <p class="alert-success"><?= $success; ?></p>
        <div class="back-link">
            <a href="index.php" class="btn">Kembali ke Daftar Event</a>
        </div>
    <?php else: ?>
        <form method="POST">
            <label>Username Game:</label>
            <input type="text" name="username_game" required>

            <label>Nama Tim:</label>
            <input type="text" name="nama_tim" required>

            <label>Nama Kapten:</label>
            <input type="text" name="nama_kapten" required>

            <label>Nomor WA Kapten:</label>
            <input type="text" name="wa_kapten" required>

            <button type="submit" class="btn">Daftar Sekarang</button>
        </form>
        <div class="back-link">
            <a href="index.php" class="btn">Kembali</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
