<?php
include('../config.php');
include('navbar.php');
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$result = $conn->query("SELECT participants.*, events.title AS event_title 
                        FROM participants 
                        LEFT JOIN events ON participants.event_id = events.event_id
                        ORDER BY participants.registered_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Participants</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-10">
  <h2 class="text-3xl font-bold text-sky-700 mb-6 text-center">Registered Participants</h2>

  <div class="overflow-x-auto bg-white shadow rounded-2xl p-6">
    <table class="min-w-full border-collapse border border-gray-300">
      <thead class="bg-sky-100">
        <tr>
          <th class="border border-gray-300 p-2">#</th>
          <th class="border border-gray-300 p-2">Name</th>
          <th class="border border-gray-300 p-2">Email</th>
          <th class="border border-gray-300 p-2">Event</th>
          <th class="border border-gray-300 p-2">Registered At</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; while($row = $result->fetch_assoc()): ?>
        <tr>
          <td class="border border-gray-300 p-2 text-center"><?= $i++ ?></td>
          <td class="border border-gray-300 p-2"><?= $row['name'] ?></td>
          <td class="border border-gray-300 p-2"><?= $row['email'] ?></td>
          <td class="border border-gray-300 p-2"><?= $row['event_title'] ?></td>
          <td class="border border-gray-300 p-2"><?= $row['registered_at'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
