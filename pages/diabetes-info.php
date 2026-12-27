<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
  <title>Informasi Mengenai Diabetes</title>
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
      <img src="../file-images/diabetes.png" alt="Diabetes" class="mx-auto rounded-lg shadow-md max-w-full h-auto">
    </div>
    <h1 class="text-center text-2xl text-blue-600 font-bold mb-6">Apakah itu Diabetes?</h1>
    <p class="text-gray-700 text-base leading-relaxed mb-6">
      Diabetes adalah satu keadaan perubatan di mana tahap gula darah (glukosa) dalam badan terlalu tinggi. Ia boleh menyebabkan pelbagai komplikasi serius jika tidak dikendalikan dengan betul. Dalam halaman ini, anda akan mendapati maklumat penting mengenai diabetes dan cara pengurusan yang betul.
    </p>

    <h2 class="bg-indigo-700 text-white text-lg font-semibold px-4 py-2 rounded mb-4">Jenis-jenis Diabetes</h2>
    <ul class="list-disc list-inside text-gray-700 space-y-2 mb-6">
      <li><strong>Diabetes Jenis 1:</strong> Terjadi apabila badan tidak dapat menghasilkan insulin, yang diperlukan untuk mengawal gula darah.</li>
      <li><strong>Diabetes Jenis 2:</strong> Terjadi apabila badan tidak dapat menggunakan insulin dengan berkesan atau tidak menghasilkan cukup insulin.</li>
      <li><strong>Diabetes Gestasi:</strong> Diabetes yang berkembang semasa kehamilan dan biasanya hilang selepas kelahiran.</li>
    </ul>

    <h2 class="bg-indigo-700 text-white text-lg font-semibold px-4 py-2 rounded mb-4">Gejala Diabetes</h2>
    <ul class="list-disc list-inside text-gray-700 space-y-2 mb-6">
      <li>Sering merasa haus atau lapar.</li>
      <li>Sering buang air kecil.</li>
      <li>Penglihatan kabur.</li>
      <li>Rasa letih yang tidak dapat dijelaskan.</li>
      <li>Luka yang lambat sembuh.</li>
    </ul>

    <h2 class="bg-indigo-700 text-white text-lg font-semibold px-4 py-2 rounded mb-4">Cara Pengurusan Diabetes</h2>
    <p class="text-gray-700 text-base leading-relaxed mb-4">
      Pengurusan diabetes adalah penting untuk mencegah komplikasi jangka panjang. Berikut adalah beberapa langkah pengurusan diabetes yang boleh diamalkan:
    </p>
    <ul class="list-disc list-inside text-gray-700 space-y-2 mb-6">
      <li>Mengawal diet dengan mengambil makanan yang seimbang dan mengelakkan makanan tinggi gula.</li>
      <li>Senaman secara teratur untuk meningkatkan sensitiviti insulin.</li>
      <li>Memantau tahap gula darah secara berkala.</li>
      <li>Mematuhi rawatan perubatan yang ditetapkan oleh doktor.</li>
    </ul>

    <h2 class="bg-indigo-700 text-white text-lg font-semibold px-4 py-2 rounded mb-4">Bila Anda Perlu Berjumpa Doktor?</h2>
    <p class="text-gray-700 text-base leading-relaxed mb-6">
      Jika anda mengalami gejala diabetes yang teruk atau sukar mengawal gula darah, adalah penting untuk berjumpa dengan doktor untuk penilaian lanjut dan rawatan yang sesuai.
    </p>

    <div class="text-center">
      <a href="../pages/home.php" class="inline-block px-6 py-3 bg-indigo-500 text-white font-semibold rounded hover:bg-white hover:text-indigo-500 border-2 border-indigo-500 transition duration-300">
        Kembali ke Halaman Utama
      </a>
    </div>
  </div>

  <footer class="bg-indigo-900 text-white py-6 mt-12">
    <div class="max-w-7xl mx-auto px-4 text-center">
      <p>&copy; 2025 Informasi Kesihatan. Semua hak cipta dilindungi.</p>
    </div>
  </footer>

</body>
</html>
