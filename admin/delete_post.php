<?php
session_start();
include '../includes/auth_check.php';
include '../config/db.php';

// Cek apakah ada ID
if (!isset($_GET['id'])) {
  die("ID artikel tidak ditemukan.");
}

$id = (int) $_GET['id'];

// Ambil data artikel berdasarkan ID
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
  die("Artikel tidak ditemukan.");
}

// Pastikan hanya penulisnya yang bisa hapus
if ($post['user_id'] != $_SESSION['user_id']) {
  die("❌ Kamu tidak memiliki izin untuk menghapus artikel ini.");
}

// Hapus komentar dulu (untuk hindari error foreign key)
$deleteComments = $conn->prepare("DELETE FROM comments WHERE post_id = ?");
$deleteComments->bind_param("i", $id);
$deleteComments->execute();

// Hapus artikelnya
$deletePost = $conn->prepare("DELETE FROM posts WHERE id = ?");
$deletePost->bind_param("i", $id);
$deletePost->execute();

header("Location: dashboard.php");
exit;
