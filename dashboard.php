<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">

  <div class="flex justify-between items-center p-6 bg-sky-700 text-white">
    <h1 class="text-2xl font-semibold">🎟 Event Admin</h1>
    <a href="logout.php" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">Logout</a>
  </div>

  <div class="p-10 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
    <a href="add_event.php" class="bg-white p-8 rounded-2xl shadow hover:shadow-lg text-center">
      <h2 class="text-xl font-bold text-sky-700 mb-2">➕ Add New Event</h2>
      <p>Add and upload upcoming events.</p>
    </a>

    <a href="manage_event.php" class="bg-white p-8 rounded-2xl shadow hover:shadow-lg text-center">
      <h2 class="text-xl font-bold text-sky-700 mb-2">🛠 Manage Events</h2>
      <p>Edit or delete existing events.</p>
    </a>

    <a href="view_participants.php" class="bg-white p-8 rounded-2xl shadow hover:shadow-lg text-center">
      <h2 class="text-xl font-bold text-sky-700 mb-2">👥 View Participants</h2>
      <p>Check all registered event participants.</p>
    </a>
  </div>

</body>
</html>
