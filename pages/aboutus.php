<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />

  <title>Tentang Kami | Woundscare</title>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      padding-top: 2rem; /* For fixed header */
      background-color: #f4f4f4;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-gray-100" onload="AOS.init()">

  <!-- Header -->
  <?php include './header.php'; ?>

  <!-- Main Content -->
  <main class="flex-grow py-16 px-4 sm:px-6 lg:px-8" data-aos="fade-up" data-aos-duration="1000">
    <div class="max-w-7xl mx-auto">

      <!-- Circle Header -->
      <header class="mb-12 flex justify-center pt-10">
        <div class="bg-blue-700 text-white rounded-full px-16 py-16 flex items-center justify-center rotate-[-3deg] shadow-lg">
          <h1 class="text-4xl font-bold rotate-[3deg] select-none">Tentang Kami</h1>
        </div>
      </header>

      <section class="bg-white rounded-xl shadow-lg p-10 space-y-10">

  <h1>
    Laman sesawang yang dilengkapi dengan maklumat berkenaan status rawatan kemajuan luka pesakit, bahan rujukan merangkumi info berkaitan luka, bahan cucian luka dan fakta diet penyembuhan luka. Dengan adanya digitalisasi maklumat rawatan luka ini, pesakit mudah untuk mengakses maklumat kesihatan luka dengan hujung jari sahaja walau dimana mereka berada.
  </h1>

  <h1>
    <span class="font-bold underline">Perkhidmatan Kami</span>
    <p>
      Laman sesawang yang dilengkapi dengan maklumat berkenaan status rawatan kemajuan luka pesakit, bahan rujukan merangkumi info berkaitan luka, bahan cucian luka dan fakta diet penyembuhan luka. Dengan adanya digitalisasi maklumat rawatan luka ini, pesakit mudah untuk mengakses maklumat kesihatan luka dengan hujung jari sahaja walau dimana mereka berada.
    </p>
  </h1>

  <h1>
    <span class="font-bold underline">Visi Kami</span>
    <p>
      Perawatan luka yang sistematik, komprehensif dan berinformatif kepada pesakit menjadi matlamat utama dalam penjagaan luka di klinik kesihatan
    </p>
  </h1>

</section>

    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-blue-900 text-white py-6 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <p>&copy; 2025 Informasi Kesihatan. Semua hak cipta dilindungi.</p>
    </div>
  </footer>

  <!-- AOS JS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>

</body>
</html>
