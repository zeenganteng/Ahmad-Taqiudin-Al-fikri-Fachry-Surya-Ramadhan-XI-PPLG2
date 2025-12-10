<?php
require "../config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil data pendaftar + event
$query = mysqli_query($koneksi, "
    SELECT 
        event_registrations.*, 
        events.title AS event_title,
        users.username AS user_name
    FROM event_registrations
    JOIN events ON events.id = event_registrations.event_id
    JOIN users ON users.id = event_registrations.user_id
    ORDER BY event_registrations.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar Event</title>
    <!-- Panggil CSS global putih-hijau -->
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h2>Daftar Pendaftar Event</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Event</th>
            <th>User</th>
            <th>Username Game</th>
            <th>Nama Tim</th>
            <th>Nama Kapten</th>
            <th>No. WA Kapten</th>
            <th>Tanggal Daftar</th>
        </tr>

        <?php if (mysqli_num_rows($query) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['event_title']) ?></td>
                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                    <td><?= htmlspecialchars($row['username_game']) ?></td>
                    <td><?= htmlspecialchars($row['nama_tim']) ?></td>
                    <td><?= htmlspecialchars($row['nama_kapten']) ?></td>
                    <td><?= htmlspecialchars($row['wa_kapten']) ?></td>
                    <td><?= htmlspecialchars($row['reg_date']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="no-data">Belum ada pendaftar.</td>
            </tr>
        <?php endif; ?>
    </table>

    <a href="admin.php" class="btn">Kembali</a>
</div>

</body>
</html>
