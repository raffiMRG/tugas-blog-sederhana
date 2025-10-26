<?php
session_start();
include '../includes/auth_check.php';
?>
<!DOCTYPE html>
<html>

<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Tulis Artikel</title>
</head>

<body class="bg-gray-100">
  <?php include '../includes/navbar_admin.php'; ?>

  <div class="max-w-3xl mx-auto py-10">
    <h1 class="text-2xl font-bold mb-5">Tulis Artikel Baru</h1>
    <form action="save_post.php" method="POST">
      <input type="text" name="title" placeholder="Judul" class="w-full border p-2 rounded mb-4" required>
      <textarea name="content" rows="10" placeholder="Isi artikel..." class="w-full border p-2 rounded mb-4" required></textarea>
      <select name="status" class="border p-2 rounded mb-4">
        <option value="draft">Simpan sebagai Draft</option>
        <option value="published">Publikasikan</option>
      </select>
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
  </div>
</body>

</html>