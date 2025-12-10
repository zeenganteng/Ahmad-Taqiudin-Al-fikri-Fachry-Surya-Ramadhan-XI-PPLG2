<?php
require "../config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// pastikan id ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID event tidak ditemukan!");
}

$id = intval($_GET['id']);
$q = mysqli_query($koneksi, "SELECT * FROM events WHERE id = $id");

if (mysqli_num_rows($q) == 0) {
    die("Event tidak ditemukan!");
}

$event = mysqli_fetch_assoc($q);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $desc  = trim($_POST['description']);
    $date  = $_POST['event_date'];
    $loc   = trim($_POST['location']);

    mysqli_query($koneksi, "
        UPDATE events SET
        title='$title',
        description='$desc',
        event_date='$date',
        location='$loc'
        WHERE id=$id
    ");

    header("Location: events.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event: <?= htmlspecialchars($event['title']); ?></title>
    <link rel="stylesheet" href="../style.css">
    <style>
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
        label { font-weight: bold; color: #2e7d32; }
        input[type="text"], input[type="date"], textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, input[type="date"]:focus, textarea:focus {
            border-color: #66bb6a;
            outline: none;
        }
        textarea { resize: vertical; min-height: 100px; }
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
        .btn:hover { background-color: #66bb6a; }
        .back-link { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Event: <?= htmlspecialchars($event['title']); ?></h2>

    <form method="POST">
        <label>Judul:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($event['title']); ?>" required>

        <label>Deskripsi:</label>
        <textarea name="description" required><?= htmlspecialchars($event['description']); ?></textarea>

        <label>Tanggal:</label>
        <input type="date" name="event_date" value="<?= $event['event_date']; ?>" required>

        <label>Lokasi:</label>
        <input type="text" name="location" value="<?= htmlspecialchars($event['location']); ?>" required>

        <button type="submit" class="btn">Update</button>
    </form>

    <div class="back-link">
        <a href="events.php" class="btn">Kembali</a>
    </div>
</div>

</body>
</html>
