<?php 
include('config.php'); 
include('navbar.php'); 

$message = "";

// Handle form submission
if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $event_id = $_POST['event_id'];

  $stmt = $conn->prepare("INSERT INTO participants (name, email, phone, event_id) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sssi", $name, $email, $phone, $event_id);

  if ($stmt->execute()) {
    echo "<script>alert('✅ Registration Successful!'); window.location='register.php';</script>";
  } else {
    echo "<script>alert('❌ Registration Failed! Try again.');</script>";
  }
}

// Capture event_id from URL
$event_id = isset($_GET['event_id']) ? $_GET['event_id'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register for Event - Evento</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F1DE] flex flex-col min-h-screen">

  <!-- Centered Registration Form -->
  <div class="flex-grow flex justify-center items-center px-4 py-20">
    <form method="POST" class="bg-white border border-[#C4A484]/40 p-8 shadow-xl rounded-2xl w-full max-w-md">
      
      <h2 class="text-3xl font-bold text-center mb-6 text-[#B87C4C]">Event Registration</h2>

      <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event_id); ?>">

      <div class="mb-4">
        <label class="block text-[#B87C4C] font-semibold mb-1">Full Name</label>
        <input type="text" name="name" placeholder="Enter your full name" required 
               class="w-full p-2 border border-[#C4A484]/50 rounded focus:ring-2 focus:ring-[#A8BBA3] outline-none">
      </div>

      <div class="mb-4">
        <label class="block text-[#B87C4C] font-semibold mb-1">Email Address</label>
        <input type="email" name="email" placeholder="example@email.com" required 
               class="w-full p-2 border border-[#C4A484]/50 rounded focus:ring-2 focus:ring-[#A8BBA3] outline-none">
      </div>

      <div class="mb-4">
        <label class="block text-[#B87C4C] font-semibold mb-1">Phone Number</label>
        <input type="text" name="phone" placeholder="Enter your phone number" required 
               class="w-full p-2 border border-[#C4A484]/50 rounded focus:ring-2 focus:ring-[#A8BBA3] outline-none">
      </div>

      <button type="submit" name="submit" 
              class="w-full bg-[#A8BBA3] hover:bg-[#B87C4C] text-white font-semibold py-2 rounded-lg transition duration-300 ease-in-out">
        Register
      </button>

    </form>
  </div>

  <?php include('footer.php'); ?>
</body>
</html>
