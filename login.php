<?php
include 'config/db.php';
session_start();

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM `admin` WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        // if (password_verify($password, $row['password'])) {
        var_dump($username, $password, $row['password']);
        if ($password === $row['password']) {
            $_SESSION['admin'] = $row['nama_admin'];
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - TK ABA</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#9ECAD6]">

  <div class="bg-white shadow-lg rounded-2xl p-8 w-80 sm:w-96 text-center">
    <h2 class="text-2xl font-bold text-[#748DAE] mb-6">Login Admin</h2>

    <?php if ($error): ?>
      <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-sm">
        <?= $error; ?>
      </div>
    <?php endif; ?>

    <form action="" method="POST" class="flex flex-col gap-4">
      <input type="text" name="username" placeholder="Username" required
        class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#748DAE]">
      <input type="password" name="password" placeholder="Password" required
        class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#748DAE]">
      <button type="submit"
        class="bg-[#748DAE] hover:bg-[#9ECAD6] text-white font-semibold rounded-lg py-2 transition-all">
        Masuk
      </button>
    </form>

    <a href="index.php"
      class="inline-block mt-4 text-[#748DAE] hover:text-[#F5CBCB] text-sm transition-colors">
      ← Kembali ke Beranda
    </a>
  </div>

</body>
</html>
