<?php
session_start();
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result()->fetch_assoc();

  if ($result && password_verify($password, $result['password'])) {
    $_SESSION['user_id'] = $result['id'];
    $_SESSION['username'] = $result['username'];
    header('Location: ../admin/dashboard.php');
    exit;
  } else {
    $error = "Username atau password salah.";
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Login</title>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">
  <form method="POST" class="bg-white p-6 rounded-lg shadow-md w-96">
    <h2 class="text-2xl font-semibold mb-4 text-center">Login Penulis</h2>
    <?php if (isset($error)): ?>
      <div class="bg-red-100 text-red-600 p-2 rounded mb-3"><?= $error ?></div>
    <?php endif; ?>
    <input type="text" name="username" placeholder="Username" class="w-full p-2 border rounded mb-3" required>
    <input type="password" name="password" placeholder="Password" class="w-full p-2 border rounded mb-3" required>
    <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Login</button>
    <p class="mt-6 text-center text-sm text-gray-500">
      Belum punya akun? <a href="register.php" class="font-medium text-blue-600 hover:text-blue-500">Register di sini</a>
    </p>
  </form>
</body>

</html>