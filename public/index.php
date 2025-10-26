<?php
include '../config/db.php';

$posts = $conn->query("SELECT * FROM posts WHERE status='published' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>

<head>
  <!-- <script src="https://cdn.tailwindcss.com"></script> -->
  <link rel="<?= $base . 'assets/tailwind.min.css' ?>" href="style.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Blog Sederhana</title>
</head>

<body class="bg-gray-50">
  <?php include '../includes/navbar_public.php'; ?>

  <div class="max-w-5xl mx-auto py-10">
    <h1 class="text-4xl font-bold mb-8 text-center">Blog Sederhana</h1>
    <div class="grid md:grid-cols-2 gap-6">
      <?php while ($row = $posts->fetch_assoc()): ?>
        <a href="post.php?id=<?= $row['id'] ?>" class="block bg-white p-5 rounded shadow hover:shadow-lg transition">
          <h2 class="text-2xl font-semibold mb-2"><?= htmlspecialchars($row['title']) ?></h2>
          <p class="text-gray-600"><?= substr(strip_tags($row['content']), 0, 120) ?>...</p>
        </a>
      <?php endwhile; ?>
    </div>
  </div>
</body>

</html>