<?php
include('../config.php');
include('navbar.php'); 
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: manage_events.php");
    exit;
}

$result = $conn->query("SELECT * FROM events WHERE event_id = $id");
$event = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $location = $_POST['location'];

    $image = $event['image_path']; // keep old image by default

    if (!empty($_FILES['image']['name'])) {
        $upload_dir = __DIR__ . "/../uploads/event_images/";
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $new_image = basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_image)) {
            $image = $new_image;
        }
    }

    $stmt = $conn->prepare("UPDATE events SET title=?, description=?, event_date=?, event_time=?, location=?, image_path=? WHERE event_id=?");
    $stmt->bind_param("ssssssi", $title, $description, $event_date, $event_time, $location, $image, $id);
    $stmt->execute();

    header("Location: manage_event.php?msg=Event+updated+successfully");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Event</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen p-10">
  <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow">
    <h2 class="text-2xl font-bold text-sky-700 mb-6">Edit Event</h2>

    <form method="POST" enctype="multipart/form-data">
      <input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" class="w-full border p-2 mb-3 rounded" required>
      <textarea name="description" class="w-full border p-2 mb-3 rounded" required><?= htmlspecialchars($event['description']) ?></textarea>
      <input type="date" name="event_date" value="<?= $event['event_date'] ?>" class="w-full border p-2 mb-3 rounded" required>
      <input type="time" name="event_time" value="<?= $event['event_time'] ?>" class="w-full border p-2 mb-3 rounded" required>
      <input type="text" name="location" value="<?= htmlspecialchars($event['location']) ?>" class="w-full border p-2 mb-3 rounded" required>

      <label class="block mb-2">Current Image:</label>
      <img src="../uploads/event_images/<?= htmlspecialchars($event['image_path']) ?>" class="w-32 h-32 object-cover rounded mb-3">

      <input type="file" name="image" class="w-full border p-2 mb-4 rounded" accept="image/*">
      <button type="submit" class="bg-sky-700 text-white px-4 py-2 rounded hover:bg-sky-800">Update Event</button>
    </form>
  </div>
</body>
</html>
