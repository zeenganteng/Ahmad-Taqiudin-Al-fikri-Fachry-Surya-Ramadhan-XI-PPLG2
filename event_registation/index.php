<?php
require "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil username
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $q = mysqli_query($koneksi, "SELECT username FROM users WHERE id=$uid");
    $u = mysqli_fetch_assoc($q);
    $_SESSION['username'] = $u['username'];
} else {
    $_SESSION['username'] = "Guest";
}

// Ambil event
$events = mysqli_query($koneksi, "SELECT * FROM events ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Event</title>
<link rel="stylesheet" href="style.css">
<style>
    body { background-color: #e8f5e9; font-family: Arial, sans-serif; margin:0; padding:0; }
    .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
    h2 { text-align: center; color: #2e7d32; margin-bottom: 20px; }
    .welcome { text-align: center; margin-bottom: 20px; }
    .btn-logout { display: block; text-align: center; margin-bottom: 30px; }
    .btn { display: inline-block; background-color: #2e7d32; color: #fff; padding: 8px 15px; text-decoration: none; border-radius: 5px; transition: 0.3s; }
    .btn:hover { background-color: #66bb6a; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
    .card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        transition: transform 0.2s;
    }
    .card:hover { transform: translateY(-5px); }
    .card img { width: 100%; height: 180px; object-fit: cover; }
    .card-body { padding: 15px; flex-grow: 1; display: flex; flex-direction: column; }
    .card-body h3 { margin: 0 0 10px; color: #2e7d32; font-size: 1.2em; }
    .card-body p { flex-grow: 1; color: #555; font-size: 0.95em; margin-bottom: 10px; }
    .card-body .event-info { font-size: 0.9em; color: #333; margin-bottom: 10px; }
    .card-body .btn { align-self: flex-start; }
    .no-event { text-align: center; font-size: 1.1em; color: #777; margin-top: 50px; }
</style>
</head>
<body>

<div class="container">
    <h2>Daftar Event Tersedia</h2>
    <p class="welcome">Selamat datang, <?= htmlspecialchars($_SESSION['username']); ?>!</p>

    <div class="btn-logout">
        <a href="logout.php" class="btn">Logout</a>
    </div>

    <?php if (mysqli_num_rows($events) > 0): ?>
        <div class="grid">
            <?php while ($row = mysqli_fetch_assoc($events)): ?>
                <div class="card">
                    <?php if (!empty($row['photo'])): ?>
                        <img src="uploads/<?= htmlspecialchars($row['photo']); ?>" alt="Foto Event">
                    <?php else: ?>
                        <img src="uploads/default.jpg" alt="Default Event">
                    <?php endif; ?>
                    <div class="card-body">
                        <h3><?= htmlspecialchars($row['title']); ?></h3>
                        <p><?= nl2br(htmlspecialchars(substr($row['description'],0,100))); ?>...</p>
                        <div class="event-info">
                            Tanggal: <?= htmlspecialchars($row['event_date']); ?><br>
                            Lokasi: <?= htmlspecialchars($row['location']); ?>
                        </div>
                        <a href="daftar_event.php?event_id=<?= $row['id']; ?>" class="btn">Daftar</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="no-event">Belum ada event tersedia.</p>
    <?php endif; ?>
</div>

</body>
</html>
