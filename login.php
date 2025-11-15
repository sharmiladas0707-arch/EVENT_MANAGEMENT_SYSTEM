<?php
include('../config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // MD5 for simplicity; use password_hash() in production

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center h-screen bg-gray-100">
  <form method="POST" class="bg-white p-8 rounded-2xl shadow-md w-96">
    <h2 class="text-2xl font-bold text-center mb-6 text-sky-700">Admin Login</h2>
    <?php if (isset($error)): ?>
      <p class="text-red-500 text-center mb-3"><?= $error ?></p>
    <?php endif; ?>
    <input type="text" name="username" placeholder="Username" class="w-full border p-2 mb-4 rounded" required>
    <input type="password" name="password" placeholder="Password" class="w-full border p-2 mb-4 rounded" required>
    <button type="submit" class="w-full bg-sky-700 text-white p-2 rounded hover:bg-sky-800">Login</button>
  </form>
</body>
</html>
