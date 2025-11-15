<?php include('navbar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - Evento</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F7F1DE] text-[#3B3B3B] flex flex-col min-h-screen font-sans">

  <!-- ABOUT HERO SECTION -->
  <section class="relative bg-cover bg-center h-[70vh]" style="background-image: url('images/img1.png');">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative z-10 flex flex-col justify-center items-center h-full text-center text-[#F7F1DE] px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-4 tracking-wide drop-shadow-lg">
        About <span class="text-[#B87C4C]">Evento</span>
      </h1>
      <p class="text-lg md:text-xl max-w-3xl leading-relaxed text-[#F7F1DE]/90">
        Creating unforgettable experiences since 2015 — blending creativity, culture, and innovation.
      </p>
    </div>
  </section>

  <!-- ABOUT CONTENT SECTION -->
  <section class="py-20 bg-gradient-to-br from-[#E6E1D3] to-[#C4D6C1]">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
      <div class="relative group">
        <img src="images/img2.jpg" alt="Our Story"
             class="rounded-2xl shadow-lg border-4 border-[#C4A484]/40 transform group-hover:scale-105 transition duration-500 ease-in-out">
        <div class="absolute inset-0 rounded-2xl bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
      </div>

      <div class="md:pl-6">
        <h2 class="text-3xl font-bold text-[#B87C4C] mb-4">Our Story</h2>
        <p class="text-gray-800 leading-relaxed mb-4">
          Founded in 2015, <strong>Evento</strong> began as a small startup with a vision to unite people through extraordinary experiences.
          Over the years, we’ve grown into one of India’s leading event management platforms — curating concerts, conferences,
          and cultural gatherings that celebrate creativity and connection.
        </p>
        <p class="text-gray-800 leading-relaxed">
          Our commitment to innovation and flawless execution has helped us collaborate with global brands and artists,
          crafting moments that stay with people long after the event ends.
        </p>
      </div>
    </div>
  </section>

  <!-- MISSION & VISION -->
  <section class="py-20 bg-[#A8BBA3]/20">
    <div class="max-w-6xl mx-auto px-6 text-center">
      <h2 class="text-3xl font-bold text-[#B87C4C] mb-12">Our Mission & Vision</h2>
      <div class="grid md:grid-cols-2 gap-10 text-left">
        
        <div class="bg-[#F7F1DE] p-8 rounded-2xl shadow-md hover:shadow-lg border border-[#C4A484]/40 transition-all duration-300 hover:-translate-y-2">
          <h3 class="text-xl font-semibold text-[#A8BBA3] mb-3">🎯 Our Mission</h3>
          <p class="text-gray-800 leading-relaxed">
            To connect people through seamless, engaging, and meaningful events — fostering culture, creativity, and collaboration that lasts a lifetime.
          </p>
        </div>

        <div class="bg-[#F7F1DE] p-8 rounded-2xl shadow-md hover:shadow-lg border border-[#C4A484]/40 transition-all duration-300 hover:-translate-y-2">
          <h3 class="text-xl font-semibold text-[#A8BBA3] mb-3">🌏 Our Vision</h3>
          <p class="text-gray-800 leading-relaxed">
            To become a global leader in event experiences — blending technology, artistry, and community to celebrate togetherness and inspiration.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- TEAM SECTION -->
  <section class="py-20 bg-gradient-to-br from-[#E6E1D3] to-[#C4D6C1]">
    <div class="max-w-5xl mx-auto px-6 text-center">
      <h2 class="text-3xl font-bold text-[#B87C4C] mb-10">Meet Our Core Team</h2>

      <div class="grid md:grid-cols-3 sm:grid-cols-2 gap-10">
        
        <!-- Member -->
        <div class="bg-[#A8BBA3]/20 rounded-xl p-6 shadow-lg hover:shadow-2xl transition duration-500 hover:-translate-y-2">
          <img src="images/img4.jpg" class="rounded-full w-36 h-36 mx-auto object-cover mb-4 border-4 border-[#B87C4C]/60">
          <h3 class="font-semibold text-[#3B3B3B] text-lg">Sweata Sharma</h3>
          <p class="text-[#6B6B6B] text-sm">Creative Director</p>
        </div>

        <div class="bg-[#A8BBA3]/20 rounded-xl p-6 shadow-lg hover:shadow-2xl transition duration-500 hover:-translate-y-2">
          <img src="images/img3.jpg" class="rounded-full w-36 h-36 mx-auto object-cover mb-4 border-4 border-[#B87C4C]/60">
          <h3 class="font-semibold text-[#3B3B3B] text-lg">Sharmila Das</h3>
          <p class="text-[#6B6B6B] text-sm">Founder & CEO</p>
        </div>

        <div class="bg-[#A8BBA3]/20 rounded-xl p-6 shadow-lg hover:shadow-2xl transition duration-500 hover:-translate-y-2">
          <img src="images/img5.jpg" class="rounded-full w-36 h-36 mx-auto object-cover mb-4 border-4 border-[#B87C4C]/60">
          <h3 class="font-semibold text-[#3B3B3B] text-lg">Sahbaz Alam</h3>
          <p class="text-[#6B6B6B] text-sm">Event Operations Head</p>
        </div>

      </div>
    </div>
  </section>

  <!-- ACHIEVEMENTS -->
  <section class="py-20 bg-[#A8BBA3]/20">
    <div class="max-w-6xl mx-auto px-6 text-center">
      <h2 class="text-3xl font-bold text-[#B87C4C] mb-10">Our Achievements</h2>
      <div class="grid sm:grid-cols-3 gap-8">
        
        <div class="bg-[#F7F1DE] p-6 rounded-xl shadow hover:shadow-lg border border-[#C4A484]/40 transition-all duration-300 hover:-translate-y-2">
          <h3 class="text-4xl font-bold text-[#A8BBA3] mb-2">250+</h3>
          <p class="text-gray-800">Events Hosted</p>
        </div>

        <div class="bg-[#F7F1DE] p-6 rounded-xl shadow hover:shadow-lg border border-[#C4A484]/40 transition-all duration-300 hover:-translate-y-2">
          <h3 class="text-4xl font-bold text-[#A8BBA3] mb-2">100+</h3>
          <p class="text-gray-800">Artists Collaborated</p>
        </div>

        <div class="bg-[#F7F1DE] p-6 rounded-xl shadow hover:shadow-lg border border-[#C4A484]/40 transition-all duration-300 hover:-translate-y-2">
          <h3 class="text-4xl font-bold text-[#A8BBA3] mb-2">50K+</h3>
          <p class="text-gray-800">Attendees Served</p>
        </div>

      </div>
    </div>
  </section>

  <?php include('footer.php'); ?>

</body>
</html>
