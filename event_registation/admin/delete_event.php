<?php
require "../config.php";

if ($_SESSION['role'] != 'admin') exit;

$id = intval($_GET['id']);

mysqli_query($koneksi, "DELETE FROM events WHERE id=$id");

header("Location: events.php");
