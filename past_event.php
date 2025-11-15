<?php include('config.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Past Events - Evento</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: linear-gradient(135deg, #E6E1D3, #C4D6C1);
    }
  </style>
</head>
<body class="flex flex-col min-h-screen text-[#29272F]">

  <!-- Section Title -->
  <section class="py-20 px-6">
    <h2 class="text-4xl md:text-5xl font-extrabold text-center text-[#5E555A] mb-12 tracking-wide">
      Highlights from Previous Years ✨
    </h2>

    <!-- Event Grid -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

      <!-- Event Card -->
      <div class="bg-white/70 backdrop-blur-lg rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 border border-[#E6A87E]/40">
        <img src="images/past2.jpg" alt="Zomaland" class="w-full h-60 object-cover rounded-t-3xl">
        <div class="p-6">
          <h3 class="text-2xl font-semibold text-[#5E555A] mb-2">ZOMALAND</h3>
          <p class="text-[#29272F]/80 leading-relaxed">An electrifying night featuring <b>TALWIINDER</b> and <b>NUCLEYA</b>, lighting up the crowd with pure energy.</p>
        </div>
      </div>

      <div class="bg-white/70 backdrop-blur-lg rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 border border-[#E6A87E]/40">
        <img src="images/past1.jpg" alt="Spring Fest" class="w-full h-60 object-cover rounded-t-3xl">
        <div class="p-6">
          <h3 class="text-2xl font-semibold text-[#5E555A] mb-2">Spring Fest</h3>
          <p class="text-[#29272F]/80 leading-relaxed">A week-long celebration of art, dance, and tradition, featuring international artists and unforgettable performances.</p>
        </div>
      </div>

      <div class="bg-white/70 backdrop-blur-lg rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 border border-[#E6A87E]/40">
        <img src="images/past3.jpg" alt="Web Summit 2021" class="w-full h-60 object-cover rounded-t-3xl">
        <div class="p-6">
          <h3 class="text-2xl font-semibold text-[#5E555A] mb-2">WEB Summit 2021</h3>
          <p class="text-[#29272F]/80 leading-relaxed">A global tech gathering where innovators and leaders shared insights shaping tomorrow’s world.</p>
        </div>
      </div>

      <div class="bg-white/70 backdrop-blur-lg rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 border border-[#E6A87E]/40">
        <img src="images/past4.png" alt="Charity Gala 2020" class="w-full h-60 object-cover rounded-t-3xl">
        <div class="p-6">
          <h3 class="text-2xl font-semibold text-[#5E555A] mb-2">Charity Gala 2020</h3>
          <p class="text-[#29272F]/80 leading-relaxed">An inspiring evening supporting education and healthcare, attended by notable personalities and donors.</p>
        </div>
      </div>

      <div class="bg-white/70 backdrop-blur-lg rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 border border-[#E6A87E]/40">
        <img src="images/past5.png" alt="Learnathon – Python Edition" class="w-full h-60 object-cover rounded-t-3xl">
        <div class="p-6">
          <h3 class="text-2xl font-semibold text-[#5E555A] mb-2">Learnathon – Python Edition</h3>
          <p class="text-[#29272F]/80 leading-relaxed">A fun and fast-paced learning event for beginners to explore Python through mini-projects and challenges.</p>
        </div>
      </div>

      <div class="bg-white/70 backdrop-blur-lg rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 border border-[#E6A87E]/40">
        <img src="images/past6.png" alt="Weekend Art Fair" class="w-full h-60 object-cover rounded-t-3xl">
        <div class="p-6">
          <h3 class="text-2xl font-semibold text-[#5E555A] mb-2">Weekend Art Fair</h3>
          <p class="text-[#29272F]/80 leading-relaxed">Discover creativity at its best — featuring local artists, handmade crafts, and live painting sessions.</p>
        </div>
      </div>

    </div>
  </section>

</body>
</html>
