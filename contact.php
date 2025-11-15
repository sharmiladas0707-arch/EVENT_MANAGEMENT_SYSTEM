<?php
include('config.php');
include('navbar.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $phone = trim($_POST['phone']);
  $msg = trim($_POST['message']);

 
  $message = "<p class='text-green-700 font-semibold text-center mt-3 bg-[#A8BBA3]/20 py-2 rounded-lg border border-[#A8BBA3]'>
  ✅ Thank you, $name! We’ll get in touch soon.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Evento</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="bg-[#F7F1DE] flex flex-col min-h-screen">

  <!-- Contact Form Section -->
  <div class="flex-grow flex justify-center items-center py-12 px-6">
    <div class="bg-[#FFF] p-10 rounded-2xl shadow-xl w-full max-w-md border border-[#C4A484]/40">
      <h1 class="text-3xl font-bold text-center text-[#B87C4C] mb-2">Contact Us</h1>
      <p class="text-center text-gray-600 mb-6">We’d love to hear from you. Get in touch below!</p>

      <!-- Success Message -->
      <?php echo $message; ?>

      <form method="POST" class="space-y-5 mt-4">
        <div>
          <label class="block text-[#3B3B3B] mb-1 font-medium">Full Name</label>
          <input type="text" name="name" required
                 class="w-full border border-[#C4A484]/40 rounded-lg p-2.5 bg-[#F7F1DE] focus:ring-2 focus:ring-[#A8BBA3] outline-none transition">
        </div>

        <div>
          <label class="block text-[#3B3B3B] mb-1 font-medium">Email</label>
          <input type="email" name="email" required
                 class="w-full border border-[#C4A484]/40 rounded-lg p-2.5 bg-[#F7F1DE] focus:ring-2 focus:ring-[#A8BBA3] outline-none transition">
        </div>

        <div>
          <label class="block text-[#3B3B3B] mb-1 font-medium">Phone</label>
          <input type="text" name="phone"
                 class="w-full border border-[#C4A484]/40 rounded-lg p-2.5 bg-[#F7F1DE] focus:ring-2 focus:ring-[#A8BBA3] outline-none transition">
        </div>

        <div>
          <label class="block text-[#3B3B3B] mb-1 font-medium">Message</label>
          <textarea name="message" rows="4" required
                    class="w-full border border-[#C4A484]/40 rounded-lg p-2.5 bg-[#F7F1DE] focus:ring-2 focus:ring-[#A8BBA3] outline-none transition"></textarea>
        </div>

        <button type="submit"
          class="w-full bg-[#B87C4C] hover:bg-[#A86F3F] text-[#F7F1DE] font-semibold py-2.5 rounded-lg transition shadow-md hover:shadow-lg">
          Send Message
        </button>
      </form>
    </div>
  </div>

  <?php include('footer.php'); ?>

</body>
</html>
