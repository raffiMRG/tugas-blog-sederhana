<?php
session_start();
include '../includes/auth_check.php';
include '../config/db.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
  die("ID artikel tidak ditemukan.");
}
$id = (int) $_GET['id'];

// Ambil data artikel
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
  die("Artikel tidak ditemukan.");
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title   = $_POST['title'];
  $content = $_POST['content'];
  $status  = $_POST['status'];

  $update = $conn->prepare("UPDATE posts SET title=?, content=?, status=? WHERE id=?");
  $update->bind_param("sssi", $title, $content, $status, $id);
  $update->execute();

  header("Location: dashboard.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit Artikel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
  <?php include '../includes/navbar_admin.php'; ?>

  <div class="max-w-3xl mx-auto py-10">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold">Edit Artikel</h1>
      <a href="dashboard.php" class="text-blue-600 hover:underline">← Kembali</a>
    </div>

    <form method="POST" class="bg-white p-6 rounded-lg shadow">
      <div class="mb-4">
        <label class="block mb-2 font-semibold">Judul</label>
        <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>"
          class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400" required>
      </div>

      <div class="mb-4">
        <label class="block mb-2 font-semibold">Isi Artikel</label>
        <textarea name="content" rows="10" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400" required><?= htmlspecialchars($post['content']) ?></textarea>
      </div>

      <div class="mb-6">
        <label class="block mb-2 font-semibold">Status</label>
        <select name="status" class="border p-2 rounded">
          <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
          <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option>
        </select>
      </div>

      <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</body>

</html>