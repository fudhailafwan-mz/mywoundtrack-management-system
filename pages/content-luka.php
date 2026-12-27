code untk content-luka.php
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
  <title>Merawat Luka di Rumah</title>
  <style>
    body {
      font-family: 'Ubuntu', sans-serif;
    }
  </style>
</head>
<body class="bg-[#f6f4ef] text-[#333] pt-16">

  <?php include './header.php'; ?>

  <div class="max-w-4xl mx-auto my-12 px-6 py-8 bg-white rounded-xl shadow-lg">
    <div class="text-center mb-6">
      <img src="../file-images/lukasiku.jpg" alt="luka siku" class="mx-auto rounded-lg shadow-md max-w-full h-auto">
    </div>
    <h1 class="text-center text-2xl text-blue-600 font-bold mb-6">Merawat Luka di Rumah</h1>
    <p class="text-gray-700 text-base leading-relaxed mb-6">
      Merawat luka di rumah adalah langkah penting untuk mencegah jangkitan dan mempercepatkan proses penyembuhan...
    </p>

    <h2 class="bg-indigo-700 text-white text-lg font-semibold px-4 py-2 rounded mb-4">Langkah-langkah Merawat Luka</h2>
    <ul class="list-disc list-inside text-gray-700 space-y-2 mb-6">
      <li><strong>Basuh tangan:</strong> Pastikan tangan anda bersih sebelum menyentuh luka...</li>
      <li><strong>Bersihkan luka:</strong> Bilas luka dengan air bersih dan suam...</li>
      <li><strong>Hentikan pendarahan:</strong> Jika luka berdarah...</li>
      <li><strong>Gunakan antiseptik:</strong> Sapukan antiseptik pada luka...</li>
      <li><strong>Tutup luka:</strong> Gunakan pembalut steril...</li>
      <li><strong>Gantikan pembalut secara berkala:</strong> Tukar pembalut setiap hari...</li>
    </ul>

    <h2 class="bg-indigo-700 text-white text-lg font-semibold px-4 py-2 rounded mb-4">Petua Tambahan</h2>
    <ul class="list-disc list-inside text-gray-700 space-y-2 mb-6">
      <li>Gunakan krim atau salap antibiotik jika disarankan oleh doktor...</li>
      <li>Elakkan menggaru atau menyentuh luka dengan tangan yang kotor...</li>
      <li>Perhatikan tanda-tanda jangkitan seperti kemerahan, bengkak, atau nanah...</li>
      <li>Pastikan anda mempunyai peti pertolongan cemas di rumah...</li>
    </ul>

    <h2 class="bg-indigo-700 text-white text-lg font-semibold px-4 py-2 rounded mb-4">Bila Anda Perlu Berjumpa Doktor?</h2>
    <p class="text-gray-700 text-base leading-relaxed mb-4">
      Walaupun kebanyakan luka kecil boleh dirawat di rumah...
    </p>
    <ul class="list-disc list-inside text-gray-700 space-y-2 mb-8">
      <li>Luka yang dalam atau besar dan memerlukan jahitan...</li>
      <li>Pendarahan yang tidak berhenti selepas 10 minit tekanan...</li>
      <li>Luka yang menunjukkan tanda-tanda jangkitan...</li>
      <li>Luka yang disebabkan oleh gigitan haiwan atau manusia...</li>
      <li>Jika anda tidak pasti sama ada anda memerlukan suntikan tetanus...</li>
    </ul>

    <div class="text-center">
      <a href="../pages/home.php" class="inline-block px-6 py-3 bg-indigo-500 text-white font-semibold rounded hover:bg-white hover:text-indigo-500 border-2 border-indigo-500 transition duration-300">
        Kembali ke Halaman Utama
      </a>
    </div>
  </div>

  <footer class="bg-indigo-900 text-white py-6">
    <div class="max-w-7xl mx-auto px-4 text-center">
      <p>&copy; 2025 Informasi Kesihatan. Semua hak cipta dilindungi.</p>
    </div>
  </footer>

</body>
</html>