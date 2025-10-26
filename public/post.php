<?php
include '../config/db.php';
$id = $_GET['id'];

$post = $conn->query("SELECT * FROM posts WHERE id=$id AND status='published'")->fetch_assoc();
if (!$post) {
  die("Artikel tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $author = $_POST['author'];
  $comment = $_POST['comment'];
  $stmt = $conn->prepare("INSERT INTO comments (post_id, author, comment) VALUES (?, ?, ?)");
  $stmt->bind_param("iss", $id, $author, $comment);
  $stmt->execute();
}

$comments = $conn->query("SELECT * FROM comments WHERE post_id=$id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>

<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <title><?= htmlspecialchars($post['title']) ?></title>
</head>

<body class="bg-gray-50">
  <?php include '../includes/navbar_public.php'; ?>

  <div class="max-w-3xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-4"><?= htmlspecialchars($post['title']) ?></h1>
    <div class="prose mb-10"><?= nl2br($post['content']) ?></div>

    <h2 class="text-2xl font-semibold mb-3">Komentar</h2>
    <form method="POST" class="mb-5">
      <input type="text" name="author" placeholder="Nama" class="border p-2 w-full mb-2 rounded" required>
      <textarea name="comment" rows="3" placeholder="Komentar..." class="border p-2 w-full mb-2 rounded" required></textarea>
      <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Kirim</button>
    </form>

    <?php while ($c = $comments->fetch_assoc()): ?>
      <div class="bg-white p-3 rounded shadow mb-2">
        <strong><?= htmlspecialchars($c['author']) ?></strong><br>
        <p><?= htmlspecialchars($c['comment']) ?></p>
      </div>
    <?php endwhile; ?>
  </div>
</body>

</html>