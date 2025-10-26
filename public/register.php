<?php
require_once '../config/db.php';

// --- Bagian Pemrosesan Form ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Ambil dan bersihkan data input
  // Menggunakan trim() untuk menghapus spasi di awal/akhir dan htmlspecialchars() untuk keamanan dasar
  $username = trim(htmlspecialchars($_POST['username']));
  $password = $_POST['password']; // Jangan bersihkan password dengan htmlspecialchars() agar karakter khusus tetap utuh

  // Validasi dasar
  if (empty($username) || empty($password)) {
    echo "Username dan Password harus diisi.";
    exit;
  }

  // 2. Hashing Password
  // password_hash() adalah cara yang disarankan untuk hashing password.
  // PASSWORD_DEFAULT saat ini menggunakan algoritma bcrypt (aman dan kuat).
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  // 3. Prepared Statement untuk INSERT data
  // Prepared Statement penting untuk mencegah SQL Injection
  $sql = "INSERT INTO users (username, password) VALUES (?, ?)";

  // Inisialisasi statement
  $stmt = $conn->prepare($sql);

  // Cek apakah statement berhasil diinisialisasi
  if ($stmt === false) {
    die("Error prepare statement: " . $conn->error);
  }

  // Bind parameter (s: string, s: string)
  // 'ss' berarti ada dua parameter, keduanya bertipe string
  $stmt->bind_param("ss", $username, $hashed_password);

  // Eksekusi statement
  if ($stmt->execute()) {
    echo "🎉 Registrasi penulis **" . htmlspecialchars($username) . "** berhasil! Password telah di-hash.";
  } else {
    // Cek jika error karena duplikasi username (UNIQUE constraint)
    if ($conn->errno == 1062) {
      echo "❌ Error: Username **" . htmlspecialchars($username) . "** sudah terdaftar. Mohon gunakan username lain.";
    } else {
      echo "❌ Error: " . $stmt->error;
    }
  }

  // Tutup statement
  $stmt->close();
}

// Tutup koneksi database
$conn->close();

?>
<!-- ====================== -->
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Penulis</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Mengatur font agar terlihat lebih bersih */
    body {
      font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
    }
  </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-md">

    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">
      ✍️ Registrasi Penulis Baru
    </h1>

    <form action="register.php" method="POST" class="space-y-6">

      <div>
        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
        <input type="text" id="username" name="username" required
          class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"
          placeholder="Masukkan username Anda">
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <input type="password" id="password" name="password" required
          class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"
          placeholder="Masukkan password rahasia">
      </div>

      <div class="pt-4">
        <button type="submit"
          class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
          Daftar Sekarang
        </button>
      </div>

    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
      Sudah punya akun? <a href="login.php" class="font-medium text-blue-600 hover:text-blue-500">Login di sini</a>
    </p>

  </div>

</body>

</html>