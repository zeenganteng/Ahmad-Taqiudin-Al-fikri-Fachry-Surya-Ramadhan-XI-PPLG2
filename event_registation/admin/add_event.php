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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $desc  = trim($_POST['description']);
    $date  = $_POST['event_date'];
    $lok   = trim($_POST['location']);
    $photo_name = null;

    // Upload foto jika ada
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = "../uploads/";
        $tmp_name = $_FILES['photo']['tmp_name'];
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_name = uniqid() . "." . $ext; // nama file unik
        move_uploaded_file($tmp_name, $upload_dir . $photo_name);
    }

    $q = "INSERT INTO events(title, description, event_date, location, photo)
          VALUES('$title', '$desc', '$date', '$lok', '$photo_name')";
    mysqli_query($koneksi, $q);

    header("Location: events.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Event</title>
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
input[type="text"], input[type="date"], textarea, input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    transition: border-color 0.3s;
}
input[type="text"]:focus, input[type="date"]:focus, textarea:focus, input[type="file"]:focus {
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
    <h2>Tambah Event</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Judul:</label>
        <input type="text" name="title" required>

        <label>Deskripsi:</label>
        <textarea name="description" required></textarea>

        <label>Tanggal:</label>
        <input type="date" name="event_date" required>

        <label>Lokasi:</label>
        <input type="text" name="location" required>

        <label>Foto Event:</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit" class="btn">Simpan</button>
    </form>

    <div class="back-link">
        <a href="events.php" class="btn">Kembali</a>
    </div>
</div>

</body>
</html>
