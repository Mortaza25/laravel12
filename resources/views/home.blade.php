<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    .glow {
      box-shadow: 0 0 15px #facc15, 0 0 30px #facc15, 0 0 45px #facc15;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 min-h-screen text-white font-sans">
  <!-- Navbar -->
  <header class="fixed w-full z-10 bg-white/10 backdrop-blur-md shadow-lg">
    <div class="max-w-7xl mx-auto flex justify-between items-center p-5">
      <h1 class="text-2xl font-extrabold tracking-wide">✨ Kelompok 5</h1>
      <nav>
        <ul class="flex gap-6 font-medium">
          <li><a href="#tentang" class="hover:text-yellow-300 transition">Tentang</a></li>
          <li><a href="#visi" class="hover:text-yellow-300 transition">Visi & Misi</a></li>
          <li><a href="#anggota" class="hover:text-yellow-300 transition">Anggota</a></li>
          <li><a href="#proyek" class="hover:text-yellow-300 transition">Proyek</a></li>
          <li><a href="#kontak" class="hover:text-yellow-300 transition">Kontak</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="pt-32 pb-24 px-6 text-center relative overflow-hidden">
    <div class="absolute -top-20 -left-20 w-72 h-72 bg-pink-400 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-pulse"></div>
    <div class="absolute -bottom-20 -right-20 w-72 h-72 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-pulse"></div>
    <h2 class="text-6xl font-extrabold drop-shadow-lg" data-aos="zoom-in" data-aos-duration="1200">Kelompok 5 🚀</h2>
    <p class="mt-6 text-lg max-w-2xl mx-auto text-white/90" data-aos="fade-up" data-aos-delay="300">
      Bersatu dengan semangat, kreatifitas, dan inovasi untuk menciptakan karya terbaik.  
      Kami percaya, <span class="font-bold text-yellow-300">kerja tim</span> adalah kunci sukses!
    </p>
    <a href="#anggota" data-aos="fade-up" data-aos-delay="600"
       class="mt-10 inline-block px-10 py-4 bg-yellow-400 text-indigo-900 font-bold rounded-full shadow-lg glow hover:scale-110 transition">
      Kenali Anggota Kami
    </a>
  </section>

  <!-- Tentang -->
  <section id="tentang" class="py-20 px-6 text-center bg-white/10 mx-6 rounded-3xl shadow-lg backdrop-blur-md max-w-6xl mx-auto" data-aos="fade-up">
    <h3 class="text-4xl font-bold mb-6">Tentang Kami</h3>
    <p class="text-lg max-w-3xl mx-auto leading-relaxed">
      Kelompok 5 adalah tim solid dengan 6 anggota hebat yang memiliki berbagai keahlian.  
      Kami berdedikasi untuk belajar, berkolaborasi, dan menghasilkan karya modern yang berdampak.  
      Dengan semangat kebersamaan, kami berusaha menghadirkan ide-ide segar, solusi kreatif, dan inovasi yang bermanfaat.
    </p>
  </section>

  <!-- Visi & Misi -->
  <section id="visi" class="py-20 px-6 max-w-6xl mx-auto">
    <h3 class="text-5xl font-bold text-center mb-16" data-aos="fade-down">🌟 Visi & Misi</h3>
    <div class="grid md:grid-cols-2 gap-12">
      <div class="bg-white/10 p-8 rounded-3xl shadow-xl backdrop-blur-md hover:scale-105 transition" data-aos="fade-right">
        <h4 class="text-3xl font-bold mb-4">Visi</h4>
        <p class="text-lg leading-relaxed">
          Menjadi kelompok yang solid, kreatif, dan inovatif dalam menciptakan karya modern yang bermanfaat bagi masyarakat serta memberikan inspirasi positif.
        </p>
      </div>
      <div class="bg-white/10 p-8 rounded-3xl shadow-xl backdrop-blur-md hover:scale-105 transition" data-aos="fade-left">
        <h4 class="text-3xl font-bold mb-4">Misi</h4>
        <ul class="space-y-3 text-left list-disc list-inside text-lg">
          <li>Meningkatkan kerjasama dan komunikasi antar anggota.</li>
          <li>Mengembangkan keterampilan individu dan tim.</li>
          <li>Menyelesaikan setiap proyek dengan penuh tanggung jawab.</li>
          <li>Menghadirkan solusi yang kreatif dan inovatif.</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Anggota -->
  <section id="anggota" class="py-24 px-6">
    <h3 class="text-5xl font-bold text-center mb-16" data-aos="zoom-in">👥 Anggota Kami</h3>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-12 max-w-6xl mx-auto">
      <div class="bg-white/10 p-8 rounded-3xl shadow-xl backdrop-blur-md hover:scale-105 transition" data-aos="flip-left">
        <img src="https://i.pravatar.cc/200?img=1" class="w-28 h-28 rounded-full mx-auto border-4 border-yellow-400" />
        <h4 class="mt-6 text-2xl font-bold">Anggota 1</h4>
        <p class="text-sm opacity-80">Ketua</p>
      </div>
      <div class="bg-white/10 p-8 rounded-3xl shadow-xl backdrop-blur-md hover:scale-105 transition" data-aos="flip-right">
        <img src="https://i.pravatar.cc/200?img=2" class="w-28 h-28 rounded-full mx-auto border-4 border-yellow-400" />
        <h4 class="mt-6 text-2xl font-bold">Anggota 2</h4>
        <p class="text-sm opacity-80">Wakil Ketua</p>
      </div>
      <div class="bg-white/10 p-8 rounded-3xl shadow-xl backdrop-blur-md hover:scale-105 transition" data-aos="flip-left">
        <img src="https://i.pravatar.cc/200?img=3" class="w-28 h-28 rounded-full mx-auto border-4 border-yellow-400" />
        <h4 class="mt-6 text-2xl font-bold">Anggota 3</h4>
        <p class="text-sm opacity-80">Sekretaris</p>
      </div>
      <div class="bg-white/10 p-8 rounded-3xl shadow-xl backdrop-blur-md hover:scale-105 transition" data-aos="flip-right">
        <img src="https://i.pravatar.cc/200?img=4" class="w-28 h-28 rounded-full mx-auto border-4 border-yellow-400" />
        <h4 class="mt-6 text-2xl font-bold">Anggota 4</h4>
        <p class="text-sm opacity-80">Bendahara</p>
      </div>
      <div class="bg-white/10 p-8 rounded-3xl shadow-xl backdrop-blur-md hover:scale-105 transition" data-aos="flip-left">
        <img src="https://i.pravatar.cc/200?img=5" class="w-28 h-28 rounded-full mx-auto border-4 border-yellow-400" />
        <h4 class="mt-6 text-2xl font-bold">Anggota 5</h4>
        <p class="text-sm opacity-80">Anggota</p>
      </div>
      <div class="bg-white/10 p-8 rounded-3xl shadow-xl backdrop-blur-md hover:scale-105 transition" data-aos="flip-right">
        <img src="https://i.pravatar.cc/200?img=6" class="w-28 h-28 rounded-full mx-auto border-4 border-yellow-400" />
        <h4 class="mt-6 text-2xl font-bold">Anggota 6</h4>
        <p class="text-sm opacity-80">Anggota</p>
      </div>
    </div>
  </section>

  <!-- Proyek -->
  <section id="proyek" class="py-20 px-6 bg-white/10 rounded-3xl mx-6 shadow-lg backdrop-blur-md max-w-6xl mx-auto" data-aos="fade-up">
    <h3 class="text-5xl font-bold text-center mb-12">🎨 Proyek & Karya Kami</h3>
    <div class="grid md:grid-cols-3 gap-8">
      <div class="bg-white/10 p-6 rounded-2xl shadow-lg hover:scale-105 transition" data-aos="zoom-in" data-aos-delay="200">
        <h4 class="text-xl font-bold mb-3">Proyek 1</h4>
        <p class="text-sm opacity-80">Membuat website portofolio dengan fitur CRUD modern menggunakan PHP & MySQL.</p>
      </div>
      <div class="bg-white/10 p-6 rounded-2xl shadow-lg hover:scale-105 transition" data-aos="zoom-in" data-aos-delay="400">
        <h4 class="text-xl font-bold mb-3">Proyek 2</h4>
        <p class="text-sm opacity-80">Aplikasi To-Do List sederhana berbasis web dengan HTML, CSS, & JavaScript.</p>
      </div>
      <div class="bg-white/10 p-6 rounded-2xl shadow-lg hover:scale-105 transition" data-aos="zoom-in" data-aos-delay="600">
        <h4 class="text-xl font-bold mb-3">Proyek 3</h4>
        <p class="text-sm opacity-80">Desain landing page modern untuk tim dengan Tailwind CSS.</p>
      </div>
    </div>
  </section>

  <!-- Testimoni -->
  <section class="py-20 px-6 max-w-6xl mx-auto text-center" data-aos="fade-up">
    <h3 class="text-4xl font-bold mb-12">💬 Testimoni</h3>
    <div class="grid md:grid-cols-3 gap-8">
      <div class="bg-white/10 p-6 rounded-2xl shadow-lg backdrop-blur-md" data-aos="fade-up" data-aos-delay="200">
        <p class="italic">"Kelompok 5 selalu punya ide kreatif dan inovatif. Kerjasama timnya luar biasa!"</p>
        <span class="block mt-4 font-bold">— Mentor A</span>
      </div>
      <div class="bg-white/10 p-6 rounded-2xl shadow-lg backdrop-blur-md" data-aos="fade-up" data-aos-delay="400">
        <p class="italic">"Saya kagum dengan hasil kerja mereka, selalu rapih dan penuh semangat."</p>
        <span class="block mt-4 font-bold">— Guru B</span>
      </div>
      <div class="bg-white/10 p-6 rounded-2xl shadow-lg backdrop-blur-md" data-aos="fade-up" data-aos-delay="600">
        <p class="italic">"Tim yang solid, saling mendukung, dan selalu memberikan yang terbaik."</p>
        <span class="block mt-4 font-bold">— Teman C</span>
      </div>
    </div>
  </section>

  <!-- Kontak -->
  <section id="kontak" class="py-20 px-6 text-center bg-white/10 rounded-3xl mx-6 shadow-lg backdrop-blur-md max-w-5xl mx-auto" data-aos="fade-up">
    <h3 class="text-4xl font-bold mb-6">📩 Kontak Kami</h3>
    <p class="mb-6 text-lg opacity-90">Hubungi kami jika ada pertanyaan, saran, atau kerja sama!</p>
    <a href="mailto:kelompok5@example.com" class="px-10 py-4 bg-yellow-400 text-indigo-900 font-bold rounded-full shadow-lg glow hover:scale-110 transition">
      Email Kelompok 5
    </a>
    <p class="mt-4 text-sm opacity-70">Atau kunjungi media sosial kami untuk update terbaru.</p>
  </section>

  <!-- Footer -->
  <footer class="py-8 mt-20 text-center text-sm text-white/80">
    © 2025 Kelompok 5 • Dibuat dengan ❤️ menggunakan Tailwind CSS + AOS.js
  </footer>

  <!-- Script AOS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      once: true, // animasi hanya sekali saat discroll
      duration: 1000 // kecepatan animasi
    });
  </script>
</body>
</html>