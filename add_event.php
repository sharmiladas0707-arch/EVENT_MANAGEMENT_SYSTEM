<?php
include('../config.php');
include('navbar.php'); 
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $location = $_POST['location'];

    // Automatically use default image
    $image_path = "default-event.jpg";

    // Insert event into database
    $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, event_time, location, image_path) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $title, $description, $event_date, $event_time, $location, $image_path);

    if ($stmt->execute()) {
        $msg = "✅ Event added successfully!";
    } else {
        $msg = "❌ Failed to add event: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Event</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen p-10">

  <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow">
    <h2 class="text-2xl font-bold text-sky-700 mb-6">Add New Event</h2>
    <?php if (isset($msg)): ?>
      <p class="text-center mb-4 <?= strpos($msg, '✅') !== false ? 'text-green-600' : 'text-red-600' ?>">
        <?= $msg ?>
      </p>
    <?php endif; ?>

    <form method="POST">
      <input type="text" name="title" placeholder="Event Title" class="w-full border p-2 mb-3 rounded" required>
      <textarea name="description" placeholder="Event Description" class="w-full border p-2 mb-3 rounded" required></textarea>
      <input type="date" name="event_date" class="w-full border p-2 mb-3 rounded" required>
      <input type="time" name="event_time" class="w-full border p-2 mb-3 rounded" required>
      <input type="text" name="location" placeholder="Location" class="w-full border p-2 mb-3 rounded" required>
      <button type="submit" class="bg-sky-700 text-white px-4 py-2 rounded hover:bg-sky-800">Add Event</button>
    </form>
  </div>

</body>
</html>
