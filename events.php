<?php 
include('config.php'); 
include('navbar.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Events - Evento</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F1DE]">

  <div class="max-w-6xl mx-auto mt-12 mb-10 px-4">
    <h1 class="text-4xl font-bold text-center text-[#B87C4C] mb-10">Upcoming Events</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
        $result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "
              <div class='bg-[#FFF] border border-[#C4A484]/40 shadow-md rounded-2xl p-6 hover:shadow-xl transition duration-300'>
                <h2 class='text-2xl font-bold text-[#B87C4C] mb-2'>{$row['title']}</h2>
                <p class='mb-3 text-gray-700 text-sm leading-relaxed'>{$row['description']}</p>
                <div class='text-sm text-gray-600 space-y-1'>
                  <p><span class='font-semibold text-[#A8BBA3]'>📅 Date:</span> {$row['event_date']}</p>
                  <p><span class='font-semibold text-[#A8BBA3]'>🕒 Time:</span> {$row['event_time']}</p>
                  <p><span class='font-semibold text-[#A8BBA3]'>📍 Location:</span> {$row['location']}</p>
                </div>
                <a href='register.php?event_id={$row['event_id']}' 
                  class='inline-block mt-4 bg-[#B87C4C] hover:bg-[#A86F3F] text-[#F7F1DE] font-semibold px-5 py-2.5 rounded-lg transition shadow-md hover:shadow-lg'>
                  Register Now
                </a>
              </div>
            ";
          }
        } else {
          echo "
            <div class='col-span-3 text-center py-10'>
              <p class='text-gray-600 text-lg'>No upcoming events available at the moment. Stay tuned!</p>
            </div>
          ";
        }
      ?>
    </div>
  </div>
   
  <?php include('footer.php'); ?>
</body>
</html>
