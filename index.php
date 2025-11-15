<?php include('config.php');
include('navbar.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Evento - Event Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 text-gray-800">

  <section class="relative bg-cover bg-center h-[85vh]" style="background-image: url('images/img6.jpg');">
    <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col justify-center items-center text-center text-white">
      <h2 class="text-5xl font-extrabold mb-4">Where Moments Become Memories.</h2>
       <p class="text-xl mb-6">Evento brings people, ideas, and celebrations together — from concerts and fests to corporate gatherings and cultural galas.</p>
      <p class="text-xl mb-6">From March 7, 2015 - Excellence in Event Planning</p>
      <a href="events.php" class="bg-cyan-400 hover:bg-cyan-500 text-black px-6 py-3 rounded-lg font-semibold">View Events</a>
    </div>
  </section>
  <?php include('past_event.php'); ?>
<?php include('footer.php'); ?>

</body>
</html>