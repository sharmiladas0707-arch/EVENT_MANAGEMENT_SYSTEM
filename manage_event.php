<?php
include('../config.php');
include('navbar.php'); 
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Handle delete action
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM events WHERE event_id = $id");
    header("Location: manage_event.php?msg=Event+deleted+successfully");
    exit;
}

$events = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Events</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-10">

  <div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-sky-700">Manage Events</h1>
  </div>

  <?php if (isset($_GET['msg'])): ?>
    <p class="text-green-600 mb-4"><?= htmlspecialchars($_GET['msg']) ?></p>
  <?php endif; ?>

  <div class="overflow-x-auto bg-white shadow rounded-2xl p-6">
    <table class="min-w-full border border-gray-300">
      <thead class="bg-sky-100">
        <tr>
          <th class="border p-2">#</th>
          <th class="border p-2">Title</th>
          <th class="border p-2">Date</th>
          <th class="border p-2">Location</th>
          <th class="border p-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1; while ($row = $events->fetch_assoc()): ?>
        <tr>
          <td class="border p-2 text-center"><?= $i++ ?></td>
          <td class="border p-2"><?= htmlspecialchars($row['title']) ?></td>
          <td class="border p-2"><?= $row['event_date'] ?></td>
          <td class="border p-2"><?= htmlspecialchars($row['location']) ?></td>
          <td class="border p-2 text-center">
            <a href="edit_event.php?id=<?= $row['event_id'] ?>" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 mr-2">Edit</a>
            <a href="?delete=<?= $row['event_id'] ?>" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600" onclick="return confirm('Are you sure you want to delete this event?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
