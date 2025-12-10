<?php
require "../config.php";

// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Cek koneksi database
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data event
$events = mysqli_query($koneksi, "SELECT * FROM events ORDER BY event_date ASC");
if (!$events) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Event</title>
    <!-- Panggil CSS global putih-hijau -->
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h2>Kelola Event</h2>
    <a href="add_event.php" class="btn">Tambah Event</a>
    <br><br>

    <table>
        <tr>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Tanggal</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>

        <?php if (mysqli_num_rows($events) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($events)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']); ?></td>
                    <td><?= htmlspecialchars($row['description']); ?></td>
                    <td><?= date("d-m-Y", strtotime($row['event_date'])); ?></td>
                    <td><?= htmlspecialchars($row['location']); ?></td>
                    <td>
                        <a href="edit_event.php?id=<?= $row['id']; ?>" class="btn">Edit</a>
                        <a href="delete_event.php?id=<?= $row['id']; ?>" class="btn" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="no-data">Belum ada event.</td>
            </tr>
        <?php endif; ?>
    </table>

    <a href="admin.php" class="btn">Kembali</a>
</div>

</body>
</html>
