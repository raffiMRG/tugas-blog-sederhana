<!-- includes/navbar_admin.php -->
<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<nav class="bg-gray-800 shadow text-white">
  <div class="max-w-6xl mx-auto px-4">
    <div class="flex justify-between items-center h-16">
      <a href="../admin/dashboard.php" class="text-2xl font-bold text-white">MyBlog Admin</a>
      <div class="space-x-6">
        <a href="../admin/dashboard.php" class="hover:text-blue-400">Dashboard</a>
        <a href="../admin/new_post.php" class="hover:text-blue-400">Tulis Baru</a>
        <a href="../public/index.php" class="hover:text-blue-400">Lihat Blog</a>
        <a href="../admin/logout.php" class="hover:text-red-400">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
      </div>
    </div>
  </div>
</nav>