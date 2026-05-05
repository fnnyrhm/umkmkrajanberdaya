<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TAHU TEMPE KRAJAN — UMKM DESA BERDAYA</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <!-- TailwindCSS CDN (Play CDN for demo) -->
  <script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    darkMode: 'class',
    theme: {
      extend: {
colors: {
  primary: '#6D9773',   // Hijau daun
  toska: '#A7C957',     // Hijau muda
  accent: '#DDB892',    // Warna kedelai / tahu
  darkbg: '#2F3E2C',    // Hijau tua earthy
  lightbg: '#F4F1EC'    // Cream bersih
},
        fontFamily: {
          poppins: ['Poppins', 'sans-serif']
        }
      }
    }
  }
</script>
  <!-- Font Awesome for icons -->
  <script src="https://kit.fontawesome.com/a2e0b5b5f6.js" crossorigin="anonymous"></script>
  <!-- AOS for scroll animations -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    :root{--glass: rgba(255,255,255,0.06)}
    body {font-family: Poppins, sans-serif}
.glass {
  background: rgba(255,255,255,0.8);
  backdrop-filter: blur(10px);
  border: 1px solid #e6e2d9;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}
    /* subtle floating animation for hero illustration */
    @keyframes floaty{0%{transform:translateY(0)}50%{transform:translateY(-8px)}100%{transform:translateY(0)}}
    .floaty{animation:floaty 6s ease-in-out infinite}
  </style>
</head>
<body class="bg-lightbg text-slate-800">

  <!-- NAVBAR -->
  <header class="sticky top-0 z-40 backdrop-blur-md glass border-b dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center gap-4">
<a href="#beranda" class="flex items-center gap-3">
  <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center bg-gray-200">
    <img 
      src="https://lh3.googleusercontent.com/d/1qmrgGI9l5H1gLTQtj2v00nTEHPdF0FRQ" 
      class="w-full h-full object-cover"
      alt="Logo"
    >
  </div>

  <div>
    <div class="text-sm font-semibold">Krajan Berdaya</div>
    <div class="text-xs text-slate-500 dark:text-slate-400">
      By Hibah Jarpak UNS 2026
    </div>
  </div>
</a>
 </div> 


        <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
          <a href="#beranda" class="hover:text-primary">Beranda</a>
          <a href="#profil" class="hover:text-primary">Profil</a>
          <a href="#produk" class="hover:text-primary">Produk</a>
          <a href="#umkm" class="hover:text-primary">UMKM</a>
          <a href="#lokasi" class="hover:text-primary">Lokasi</a>
          <a href="#keuangan" class="hover:text-primary">Keuangan</a>
          <a href="#kontak" class="hover:text-primary">Kontak</a>
        </nav>

        <div class="flex items-center gap-3">
          <button id="darkToggle" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-gray-700" title="Toggle Dark Mode"><i class="fa fa-moon-o"></i></button>
<button id="loginBtn" onclick="openLogin()" class="px-3 py-2 bg-primary text-white rounded">
  Masuk
</button>
          </div>
      </div>
    </div>
  </header>

  <!-- HERO -->
  <main id="beranda" class="pt-10">
    <section class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-7" data-aos="fade-up">
        <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight bg-gradient-to-r from-primary via-accent to-toska bg-clip-text text-transparent">
  DESA KRAJAN — SENTRA UMKM TAHU & TEMPE BERKUALITAS
</h1>
        <p class="mt-4 text-lg text-slate-600 dark:text-slate-300">Temukan berbagai UMKM tahu dan tempe terbaik di Desa Krajan yang telah berpengalaman dalam menghasilkan produk berkualitas tinggi dengan cita rasa khas dan proses produksi yang terjaga.</p>

        <div class="mt-6 flex flex-wrap gap-3">
          <a href="#produk" class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-gradient-to-r from-primary to-accent text-white shadow-lg hover:shadow-accent/50 transform hover:scale-105 transition">Beli Tahu & Tempe <i class="fa fa-arrow-right ml-2"></i></a>
          <a href="#umkm" class="inline-flex items-center gap-2 px-5 py-3 rounded-md border border-slate-300 dark:border-gray-700">Lihat UMKM</a> 
        </div>
 </div> 

<div class="lg:col-span-5 flex justify-center" data-aos="fade-left">
  <div class="w-full max-w-lg p-6 rounded-2xl glass shadow-xl floaty">

<div class="w-full relative pt-[56.25%] rounded-xl overflow-hidden shadow-lg">
  <video autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover">
    <source src="https://res.cloudinary.com/dhk3fncae/video/upload/v1776428133/0417_1_ahwpio.mp4" type="video/mp4">
  </video>
</div>

    <div class="mt-4 text-sm text-slate-500">
      Profil Desa Krajan & UMKM Tahu Tempe
    </div>

  </div>
</div>

</section>

    <!-- PROFIL -->
<section id="profil" class="max-w-7xl mx-auto mt-12 px-6" data-aos="fade-up">
  <div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow-lg border border-slate-200 dark:border-gray-700">

    <h2 class="text-2xl font-semibold bg-gradient-to-r from-primary to-accent bg-clip-text text-transparent">
      Profil Desa
    </h2>

    <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-6">

      <div class="md:col-span-2 text-slate-700 dark:text-slate-300 leading-relaxed">
        <p>
          Desa Krajan dikenal sebagai sentra UMKM tahu dan tempe yang menjadi sumber penghidupan masyarakat. Dengan kualitas produk yang terjaga dan mulai memanfaatkan teknologi digital, UMKM di desa ini terus berkembang menuju usaha yang lebih modern dan berdaya saing.
        </p>

        <div class="space-y-4 mt-6">

          <div>
            <h3 class="text-lg font-semibold text-primary">Visi</h3>
            <p>Menjadi sentra UMKM tahu dan tempe yang unggul, mandiri, dan berdaya saing.</p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-accent">Misi</h3>
            <ol class="list-decimal ml-5 space-y-1">
              <li>Meningkatkan kualitas produk UMKM</li>
              <li>Mengembangkan keterampilan pelaku usaha</li>
              <li>Memanfaatkan teknologi digital</li>
              <li>Memperluas pemasaran produk</li>
            </ol>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-toska">Tujuan</h3>
            <ol class="list-decimal ml-5 space-y-1">
              <li>Meningkatkan daya saing UMKM</li>
              <li>Mengoptimalkan pengelolaan usaha</li>
              <li>Memperluas jangkauan pasar</li>
              <li>Meningkatkan kesejahteraan masyarakat</li>
            </ol>
          </div>

        </div>
      </div>

      <div class="rounded-xl overflow-hidden shadow-lg border border-slate-200">
        <img 
          src="https://res.cloudinary.com/dhk3fncae/image/upload/c_crop,ar_3:4/v1776427748/WhatsApp_Image_2026-04-17_at_18.48.17_2_mdzz3c.jpg" 
          class="w-full h-full object-cover"
        >
      </div>

    </div>
  </div>
</section>

    <!-- PRODUK -->
<section id="produk" class="max-w-7xl mx-auto mt-12 px-6" data-aos="fade-up">
  <h2 class="text-2xl font-semibold">Katalog Produk</h2>
  <p class="text-slate-500 mt-2">Memproduksi berbagai jenis tahu tempe.</p>

  <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">

  <!-- Produk 1 -->
  <div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition border border-primary/30">
<img 
  src="https://res.cloudinary.com/dhk3fncae/image/upload/v1776422337/tahu-pong.jpg_f3hm1g.jpg"
  alt="Tahu Pong"
  class="w-full h-40 object-cover rounded-lg mb-4">
    <h3 class="text-lg font-semibold text-primary">Tahu Pong</h3>
    <p class="text-sm text-slate-600 mt-2">
      Tahu pong khas dengan bagian dalam kosong dan tekstur renyah di luar. Cocok untuk camilan maupun lauk.
    </p>
  </div>

  <!-- Produk 2 -->
  <div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition border border-primary/30">
    <img src="https://res.cloudinary.com/dhk3fncae/image/upload/v1776422937/tahu_takwa_yiyimf.jpg" 
         alt="Tahu Takwa"
         class="w-full h-40 object-cover rounded-lg mb-4">

    <h3 class="text-lg font-semibold text-accent">Tahu Takwa</h3>
    <p class="text-sm text-slate-600 mt-2">
      Tahu dengan tekstur padat dan rasa gurih khas. Cocok diolah menjadi berbagai masakan tradisional.
    </p>
  </div>

  <!-- Produk 3 -->
  <div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition border border-primary/30">
    <img src="https://res.cloudinary.com/dhk3fncae/image/upload/v1776423133/tahu_putih_wgg6pi.jpg" 
         alt="Tahu Sayur"
         class="w-full h-40 object-cover rounded-lg mb-4">

    <h3 class="text-lg font-semibold text-toska">Tahu Sayur</h3>
    <p class="text-sm text-slate-600 mt-2">
      Tahu untuk sayur adalah jenis tahu yang umum digunakan dalam masakan berkuah atau tumisan, biasanya berupa tahu putih padat.
    </p>
  </div>

</div></section>

    <!-- DAFTAR UMKM -->
    <section id="umkm" class="max-w-7xl mx-auto mt-12 px-6" data-aos="fade-up">
      <h2 class="text-2xl font-semibold">Daftar UMKM</h2>
      <p class="text-slate-500 mt-2">Beli/pesan tahu tempe di pabrik pilihanmu.</p>

<div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

  <!-- UMKM 1 -->
  <div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition">
    
    <img 
      src="https://res.cloudinary.com/dhk3fncae/image/upload/c_crop,ar_1:1/v1776480387/WhatsApp_Image_2026-04-17_at_18.48.17_f2minq.jpg" 
      class="w-full h-40 object-cover rounded-lg mb-4"
      alt="UMKM 1">

    <h4 class="font-semibold text-lg">Sari Murni</h4>

    <p class="text-sm text-slate-500 mt-2">
      Jl. Mr. Sartono No. 137
    </p>

    <a 
      href="https://wa.me/6285725066263" 
      target="_blank"
      class="mt-4 inline-block w-full text-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
      <i class="fa fa-whatsapp mr-2"></i>Chat WhatsApp
    </a>

  </div>

  <!-- UMKM 2 -->
  <div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition">
    
    <img 
      src="https://res.cloudinary.com/dhk3fncae/image/upload/v1776481289/WhatsApp_Image_2026-04-18_at_09.58.01_kpye1z.jpg" 
      class="w-full h-40 object-cover rounded-lg mb-4"
      alt="UMKM 2">

    <h4 class="font-semibold text-lg">Mbak Maya</h4>

    <p class="text-sm text-slate-500 mt-2">
      Jl. Inspeksi, Mojosongo.
    </p>

    <a 
      href="https://wa.me/6281548799080" 
      target="_blank"
      class="mt-4 inline-block w-full text-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
      <i class="fa fa-whatsapp mr-2"></i>Chat WhatsApp
    </a>

  </div>

  <!-- UMKM 3 -->
  <div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition">
    
    <img 
      src="https://via.placeholder.com/400x250?text=UMKM+Tahu+Berkah" 
      class="w-full h-40 object-cover rounded-lg mb-4"
      alt="UMKM 3">

    <h4 class="font-semibold text-lg">Tahu Berkah</h4>

    <p class="text-sm text-slate-500 mt-2">
      Jl. xxx
    </p>

    <a 
      href="https://wa.me/6281122233344" 
      target="_blank"
      class="mt-4 inline-block w-full text-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
      <i class="fa fa-whatsapp mr-2"></i>Chat WhatsApp
    </a>

  </div>

  <!-- UMKM 4 -->
  <div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition">
    
    <img 
      src="https://via.placeholder.com/400x250?text=Pabrik+Tempe+Sejahtera" 
      class="w-full h-40 object-cover rounded-lg mb-4"
      alt="UMKM 4">

    <h4 class="font-semibold text-lg">Tempe Sejahtera</h4>

    <p class="text-sm text-slate-500 mt-2">
      Jl. xxx
    </p>

    <a 
      href="https://wa.me/6285566677788" 
      target="_blank"
      class="mt-4 inline-block w-full text-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
      <i class="fa fa-whatsapp mr-2"></i>Chat WhatsApp
    </a>

  </div>

</div>

<div class="text-center mt-8">
<button 
  onclick="openUMKMPage()"
  class="px-6 py-3 bg-gradient-to-r from-primary to-accent text-white rounded-lg shadow hover:scale-105 transition">
  Lihat Lainnya
</button>
</div>


  <!-- Modal PDF -->
<div id="pdfModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">
  <div class="w-11/12 h-5/6 bg-white rounded-xl overflow-hidden">
    <div class="flex justify-between items-center p-3 bg-slate-200">
      <h3 class="font-semibold">Modul</h3>
      <button onclick="closePdf()" class="px-3 py-1 bg-red-500 text-white rounded">Tutup</button>
    </div>
    <iframe id="pdfViewer" src="" class="w-full h-full"></iframe>
  </div>
</div>

  <!-- Scripts -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({duration:700, once:true});

    // Dark mode toggle
    const darkToggle = document.getElementById('darkToggle');
    darkToggle.addEventListener('click', () => {
      document.documentElement.classList.toggle('dark');
      localStorage.setItem('ai_lab_dark', document.documentElement.classList.contains('dark'));
    });
    if (localStorage.getItem('ai_lab_dark') === 'true') document.documentElement.classList.add('dark');

    // Modul PDF
    function openModule(name){
      document.getElementById('pdfModal').classList.remove('hidden');
      document.getElementById('pdfModal').classList.add('flex');
    }

    // Video
    function openVideo(){
      document.getElementById('videoModal').classList.remove('hidden');
      document.getElementById('videoModal').classList.add('flex');
      document.getElementById('labVideo').play();
    }
    function closeVideo(){
      document.getElementById('videoModal').classList.add('hidden');
      document.getElementById('videoModal').classList.remove('flex');
      document.getElementById('labVideo').pause();
    }
function openLogin(){
  const modal = document.getElementById("loginModal");

  modal.classList.remove("hidden");
  modal.style.display = "flex"; // 🔥 paksa tampil
}
  </script>

<!-- LOKASI -->
<section id="lokasi" class="max-w-7xl mx-auto mt-12 px-6" data-aos="fade-up">
  <h2 class="text-2xl font-semibold">Lokasi Desa Krajan</h2>
  <p class="text-slate-500 mt-2">Lihat lokasi Desa Krajan melalui peta di bawah ini.</p>

  <div class="mt-6 rounded-2xl overflow-hidden shadow-lg border">

    <!-- Gambar Peta -->
    <img 
      src="https://res.cloudinary.com/dhk3fncae/image/upload/v1776484156/Screenshot_2026-04-18_104821_fjsqdq.png" 
      alt="Peta Desa Krajan"
      class="w-full h-[400px] object-cover">

  </div>

  <!-- Tombol Google Maps -->
  <div class="mt-6 text-center">
    <a 
      href="https://maps.google.com" 
      target="_blank"
      class="inline-block px-6 py-3 bg-gradient-to-r from-primary to-accent text-white rounded-lg shadow hover:scale-105 transition">
      📍 Buka di Google Maps
    </a>
  </div>
</section>

<!-- SISTEM PENCATATAN KEUANGAN -->
<section id="keuangan" class="max-w-7xl mx-auto mt-12 px-6" data-aos="fade-up">
  <h2 class="text-2xl font-semibold">Fasilitas Pencatatan Keuangan UMKM</h2>
  <p class="text-slate-500 mt-2">
    Diperuntukkan bagi UMKM yang membutuhkan sistem pencatatan sederhana.
  </p>

  <!-- CARD PUTIH -->
<div class="mt-8 w-full p-6 bg-white rounded-2xl shadow-lg border text-center">
  
    <!-- TOMBOL LOGIN KE KEUANGAN -->
    <button 
      onclick="openLogin()"
      class="px-8 py-4 bg-gradient-to-r from-primary to-accent text-white rounded-2xl shadow-xl hover:scale-105 hover:shadow-accent/50 transition text-lg font-semibold">
      
      📊 Mulai Pencatatan Keuangan
    </button>

    <p class="text-sm text-slate-500 mt-3">
      Login terlebih dahulu untuk mengakses sistem keuangan
    </p>

  </div>
</section>

    <!-- KONTAK -->
    <section id="kontak" class="max-w-7xl mx-auto mt-12 px-6 mb-20" data-aos="fade-up">
      <h2 class="text-2xl font-semibold">Kontak / Bergabung</h2>
      <p class="text-slate-500 mt-2">Daftarkan UMKM, atau hubungi tim pengembang.</p>

      <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
<form 
  name="kontak"
  method="POST"
  data-netlify="true"
  class="p-6 rounded-xl glass shadow"
>
  <input type="hidden" name="form-name" value="kontak" />

  <div class="grid grid-cols-1 gap-4">

    <!-- Nama -->
    <input 
      required 
      name="nama"
      class="p-3 rounded border" 
      placeholder="Nama Lengkap" />

    <!-- No HP -->
    <input 
      required 
      type="tel"
      name="nohp"
      class="p-3 rounded border" 
      placeholder="Nomor HP / WhatsApp" />

    <!-- Alamat -->
    <textarea 
      required
      name="alamat"
      class="p-3 rounded border" 
      placeholder="Alamat Lengkap"></textarea>

    <!-- Tombol -->
    <div class="flex gap-3">
      <button type="submit" class="px-4 py-2 bg-primary text-white rounded">
        Kirim
      </button>
      <button type="reset" class="px-4 py-2 border rounded">
        Reset
      </button>
    </div>

  </div>
</form>

        <div class="p-6 rounded-xl glass shadow">
          <h4 class="font-semibold">Info Kontak</h4>
          <p class="text-sm text-slate-500 mt-2">Krajan Berdaya — by Tim Hibah Jarpak Pendidikan Akuntansi FKIP | UNS 2026</p>
          <div class="mt-4 space-y-2 text-sm">
            <div>Alamat: Jalan Ir. Sutami No. 36 A, Kentingan, Jebres, Kota Surakarta, Jawa Tengah 57126, Indonesia.</div>
            <div>Instagram: <span class="text-slate-500">@hibahjarpak_krajanmojosongo</span></div>
            <div>TikTok: <span class="text-slate-500">@hibahjarpakkrajan</span></div>

          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="max-w-7xl mx-auto px-6 py-6 text-sm text-slate-500">
      <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <div>© <strong>Krajan Berdaya</strong> — by Tim Hibah Jarpak Pendidikan Akuntansi FKIP | UNS 2026</div>
        <div class="flex items-center gap-3">
          <a class="hover:text-primary">Privacy</a>
          <a class="hover:text-primary">Terms</a>
        </div>
      </div>
    </footer>
  </main>

  <!-- Floating Chatbot (simulated) -->
  <div id="chatbot" class="fixed right-6 bottom-6 z-50">
<a 
  href="https://instagram.com/hibahjarpak_krajanmojosongo" 
  target="_blank"
  class="w-14 h-14 rounded-full bg-gradient-to-r from-primary to-accent text-white shadow-lg animate-pulse hover:scale-110 transition flex items-center justify-center text-xl">
  
<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
  <path d="M7.75 2C4.678 2 2 4.678 2 7.75v8.5C2 19.322 4.678 22 7.75 22h8.5C19.322 22 22 19.322 22 16.25v-8.5C22 4.678 19.322 2 16.25 2h-8.5zM12 7a5 5 0 110 10 5 5 0 010-10zm6.5-.75a1.25 1.25 0 11-2.5 0 1.25 1.25 0 012.5 0z"/>
</svg>
</a>
  </div>

  <!-- Student Dashboard Modal (demo) -->
  <div id="dashboardModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
    <div class="w-full max-w-3xl p-6 bg-white dark:bg-gray-900 rounded-2xl shadow-2xl">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h3 class="text-xl font-semibold">Dashboard Mahasiswa</h3>
          <div class="text-sm text-slate-500">Progress & tugas — tampilan demo futuristik</div>
        </div>
        <button onclick="closeDashboard()" class="text-slate-500">✕</button>
      </div>

<div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">

  <!-- Produk 1 -->
<div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition border border-primary/30">

  <div class="w-full aspect-[4/3] overflow-hidden rounded-lg mb-4">
<img 
  src="https://res.cloudinary.com/dhk3fncae/image/upload/v1776422337/tahu-pong.jpg_f3hm1g.jpg"
  alt="Tahu Pong"
  class="w-full h-full object-cover"
/>
  </div>

  <h3 class="text-lg font-semibold text-primary">Tahu Pong</h3>
  <p class="text-sm text-slate-600 mt-2">
    Tahu pong khas dengan bagian dalam kosong dan tekstur renyah di luar.
  </p>

</div>

  <!-- Produk 2 -->
  <div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition border border-primary/30">
    <img src="https://via.placeholder.com/400x250?text=Tahu+Takoa" 
         alt="Tahu Takoa"
         class="w-full h-40 object-cover rounded-lg mb-4">

    <h3 class="text-lg font-semibold text-accent">Tahu Takoa</h3>
    <p class="text-sm text-slate-600 mt-2">
      Tahu dengan tekstur padat dan rasa gurih khas. Cocok diolah menjadi berbagai masakan tradisional.
    </p>
  </div>

  <!-- Produk 3 -->
  <div class="p-5 rounded-xl glass shadow hover:shadow-accent/40 hover:scale-105 transition border border-primary/30">
    <img src="https://via.placeholder.com/400x250?text=Tahu+Sayur" 
         alt="Tahu Sayur"
         class="w-full h-40 object-cover rounded-lg mb-4">

    <h3 class="text-lg font-semibold text-toska">Tahu Sayur</h3>
    <p class="text-sm text-slate-600 mt-2">
      Tahu isi dengan campuran sayuran segar di dalamnya. Lezat, bergizi, dan cocok untuk semua kalangan.
    </p>
  </div>

</div>
        <div>
          <h4 class="font-semibold">Tugas & Nilai</h4>
          <ul class="mt-3 space-y-2 text-sm">
            <li>Jurnal Otomatis — <span class="font-semibold">Belum selesai</span></li>
            <li>Analisis ESG — <span class="font-semibold">Terkumpul</span></li>
            <li>Proyek Mitra — <span class="font-semibold">Dalam proses</span></li>
          </ul>
          <div class="mt-4">
            <button class="px-4 py-2 rounded bg-primary text-white">Unduh Sertifikat</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ========== SCRIPTS ========== -->
  <script>
    // Script modul PDF
    function openModule(el){
      const pdfFile = el.getAttribute("data-pdf");
      document.getElementById("pdfViewer").src = pdfFile;
      document.getElementById("pdfModal").classList.remove("hidden");
      document.getElementById("pdfModal").classList.add("flex");
    }

  </script>



<!-- HALAMAN DETAIL UMKM -->
<div id="umkmPage" class="fixed inset-0 bg-lightbg z-50 hidden overflow-y-auto">

  <!-- Header -->
  <div class="sticky top-0 bg-white shadow p-4 flex justify-between items-center">
    <h2 class="text-xl font-semibold">Daftar UMKM Lengkap</h2>
    <button onclick="closeUMKMPage()" class="px-3 py-1 bg-red-500 text-white rounded">
      Tutup
    </button>
  </div>

  <!-- List -->
  <div class="max-w-4xl mx-auto p-6 space-y-6">

    <!-- ITEM 1 -->
    <div class="flex gap-4 p-4 rounded-xl glass shadow">
      <img src="https://res.cloudinary.com/dhk3fncae/image/upload/c_crop,ar_1:1/v1776480387/WhatsApp_Image_2026-04-17_at_18.48.17_f2minq.jpg" class="w-32 h-24 object-cover rounded-lg">

      <div class="flex-1">
        <h4 class="font-semibold text-lg">Sari Murni</h4>
        <p class="text-sm text-slate-500">Jl. Mr. Sartono No. 137</p>

        <a href="https://wa.me/6285725066263" target="_blank"
           class="inline-block mt-2 px-4 py-2 bg-green-500 text-white rounded">
          Chat WhatsApp
        </a>
      </div>
    </div>

    <!-- ITEM 2 -->
    <div class="flex gap-4 p-4 rounded-xl glass shadow">
      <img src="https://res.cloudinary.com/dhk3fncae/image/upload/v1776481289/WhatsApp_Image_2026-04-18_at_09.58.01_kpye1z.jpg" class="w-32 h-24 object-cover rounded-lg">

      <div class="flex-1">
        <h4 class="font-semibold text-lg">Mbak Maya</h4>
        <p class="text-sm text-slate-500">Jl. Inspeksi, Mojosongo, Jebres.</p>

        <a href="https://wa.me/6281548799080" target="_blank"
           class="inline-block mt-2 px-4 py-2 bg-green-500 text-white rounded">
          Chat WhatsApp
        </a>
      </div>
    </div>


  </div>

</div>

<script>
function openUMKMPage(){
  document.getElementById("umkmPage").classList.remove("hidden");
}

function closeUMKMPage(){
  document.getElementById("umkmPage").classList.add("hidden");
}
</script>

<div id="loginModal" class="hidden fixed inset-0 bg-black/50 z-[9999] items-center justify-center">
  <div class="bg-white p-6 rounded-xl shadow-xl w-80 relative z-[10000]">

    <input id="kodeUsaha" placeholder="Kode Usaha" class="border p-2 mb-2 w-full">

    <button onclick="login()" class="bg-green-500 text-white px-4 py-2 w-full">
      Login
    </button>

  </div>
</div>
<script>

function login(){
  const kode = document.getElementById("kodeUsaha").value;

  fetch("login.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    credentials: "include",
    body: `kode=${encodeURIComponent(kode)}`
  })
  .then(res => res.json())
  .then(res => {
    if(res.status === "success"){
      alert("Login berhasil");
      window.location.href = "dashboard.php";
    } else {
      alert("Kode usaha salah");
    }
  });
}
</script>

</body>
</html>
