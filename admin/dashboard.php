<?php
session_start();
include '../includes/auth_check.php';
include '../config/db.php';

$posts = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");

// var_dump($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html>

<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Dashboard</title>
</head>

<body class="bg-gray-100">
  <div class="max-w-5xl mx-auto py-10">
    <?php include '../includes/navbar_admin.php'; ?>
    <h1 class="text-3xl font-bold mb-5">Dashboard Penulis</h1>
    <a href="new_post.php" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">+ Tulis Baru</a>
    <a href="../public/logout.php" class="float-right bg-gray-400 text-white px-4 py-2 rounded">Logout</a>
    <table class="w-full bg-white rounded shadow mt-5">
      <tr class="bg-gray-200">
        <th class="p-3 text-left">Judul</th>
        <th class="p-3">Status</th>
        <th class="p-3">Aksi</th>
      </tr>
      <?php while ($row = $posts->fetch_assoc()): ?>
        <tr>
          <td class="p-3"><?= htmlspecialchars($row['title']) ?></td>
          <td class="p-3"><?= $row['status'] ?></td>
          <td class="p-3 text-center">
            <a href="edit_post.php?id=<?= $row['id'] ?>" class="text-blue-500">Edit</a> |
            <a href="delete_post.php?id=<?= $row['id'] ?>" class="text-red-500" onclick="return confirm('Yakin hapus?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>

</html>