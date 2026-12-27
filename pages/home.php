<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
 
  <!-- Toastify CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <!-- Toastify JS -->
  <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <title>MYwoundTrack | Utama</title>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      padding-top: 4rem; /* Add padding for fixed header */
    }
  </style>

  <!-- AOS JS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
</head>

<body class="min-h-screen flex flex-col bg-white" onload="AOS.init()">

  <!-- Header -->
  <?php include 'header.php'; ?>

 <!-- Hero Section -->
<section class="bg-[#f9fafb] py-14" data-aos="fade-up" data-aos-duration="1000">
  <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
      <div class="flex-1 space-y-6">
        <h1 class="text-4xl sm:text-5xl font-bold text-gray-900">
          <span class="block">Welcome to</span>
          <span class="block text-blue-600">MYwoundTrack</span>
        </h1>
        <h2 class="text-xl sm:text-2xl text-gray-600 font-medium">
          Your Personal Companion for Wound Tracking and Healing
        </h2>
        <h2 class="text-xl sm:text-2xl text-gray-600 font-medium">
          Track. Heal. Connect with Care
        </h2>

        <!-- Collaboration Images Section -->
        <div class="flex items-center gap-6 mt-6">
          <!-- Klinik Image -->
          <img src="../file-images/kk.png" alt="Klinik Kesihatan" class="w-32 h-auto " />

          <!-- Divider -->
          <div class="h-28 border-l-2 border-gray-400"></div>

          <!-- UTeM Image -->
          <img src="../file-images/utem.jpg" alt="UTeM Collaboration" class="w-44 h-auto rounded shadow-md" />
        </div>

      </div>
      <div class="flex-1 flex justify-center">
        <img src="../file-images/frontpage.jpg" class="w-[350px] h-auto rounded-lg" alt="Clinic Image" data-aos="zoom-in" data-aos-duration="1000">
      </div>
    </div>
  </div>
</section>




  

  <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white" data-aos="fade-up" data-aos-duration="1000">
  <div class="max-w-7xl mx-auto">
    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
      
      <!-- Card 1 -->
      <figure class="relative h-48 overflow-hidden rounded-xl shadow-lg bg-white group cursor-pointer" onclick="openModal('../file-images/Picture4.png')">
        <img src="../file-images/Picture4.png" alt="Luka bernanah"
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
        <figcaption class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-white">
        </figcaption>
      </figure>

      <!-- Card 2 -->
      <figure class="relative h-48 overflow-hidden rounded-xl shadow-lg bg-white group cursor-pointer" onclick="openModal('../file-images/Picture2.png')">
        <img src="../file-images/Picture2.png" alt="Merawat luka di rumah"
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
        <figcaption class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-white">
        </figcaption>
      </figure>

      <!-- Card 3 -->
      <figure class="relative h-48 overflow-hidden rounded-xl shadow-lg bg-white group cursor-pointer" onclick="openModal('../file-images/chart.png')">
        <img src="../file-images/chart.png" alt="Jenis luka"
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
        <figcaption class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-white">
        </figcaption>
      </figure>

      <!-- Card 4 -->
      <figure class="relative h-48 overflow-hidden rounded-xl shadow-lg bg-white group cursor-pointer" onclick="openModal('../file-images/Picture1.png')">
        <img src="../file-images/Picture1.png" alt="Jenis luka"
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
        <figcaption class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-white">
        </figcaption>
      </figure>

      <!-- Card 5 -->
      <figure class="relative h-48 overflow-hidden rounded-xl shadow-lg bg-white group cursor-pointer" onclick="openModal('../file-images/time.png')">
        <img src="../file-images/time.png" alt="Jenis luka"
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
        <figcaption class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-white">
        </figcaption>
      </figure>

      <!-- Card 6 -->
      <figure class="relative h-48 overflow-hidden rounded-xl shadow-lg bg-white group cursor-pointer" onclick="openModal('../file-images/woundassessment1.png')">
        <img src="../file-images/woundassessment1.png" alt="Jenis luka"
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
        <figcaption class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-white">
        </figcaption>
      </figure>

      <!-- Card 7 -->
      <figure class="relative h-48 overflow-hidden rounded-xl shadow-lg bg-white group cursor-pointer" onclick="openModal('../file-images/caknakaki.png')">
        <img src="../file-images/caknakaki.png" alt="Jenis luka"
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
        <figcaption class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-white">
        </figcaption>
      </figure>

    </div>
  </div>
</section>

<!-- Modal -->
<div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-75 p-4">
  <div class="relative max-w-4xl w-full">
    <button onclick="closeModal()" class="absolute -top-10 right-0 text-white hover:text-gray-300 text-3xl">&times;</button>
    <img id="modalImage" src="" alt="Expanded view" class="w-full h-auto max-h-[80vh] object-contain">
  </div>
</div>

<script>
  function openModal(imageSrc) {
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    
    modalImage.src = imageSrc;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden'; // Prevent scrolling
  }

  function closeModal() {
    const modal = document.getElementById('imageModal');
    
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = 'auto'; // Re-enable scrolling
  }

  // Close modal when clicking outside the image
  document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeModal();
    }
  });

  // Close modal with ESC key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeModal();
    }
  });
</script>



  <!-- Diabetes Section -->
  <section class="py-16 px-4 sm:px-6 lg:px-8 bg-gray-50" data-aos="fade-up" data-aos-duration="1000">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-col lg:flex-row items-center gap-12">
        <div class="flex-1 space-y-6">
          <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">Ketahui Lebih Lanjut Mengenai Diabetes</h1>
          <h3 class="text-2xl font-semibold text-gray-800">Apa itu Diabetes?</h3>
          <p class="text-gray-600 text-lg">
            Diabetes adalah keadaan yang berlaku apabila gula darah anda (glukosa) terlalu tinggi. Ia berkembang apabila pankreas anda tidak menghasilkan insulin yang mencukupi atau apabila badan anda tidak bertindak balas terhadap kesan insulin dengan betul.
          </p>
          <a href="diabetes-info.php" class="inline-block px-6 py-3 bg-indigo-500 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-colors duration-300">
            Klik Sini
          </a>
        </div>
        <div class="flex-1">
          <img src="../file-images/diabetes.jpeg" alt="Diabetes Info" class="w-full h-auto rounded-lg shadow-xl" data-aos="zoom-in" data-aos-duration="1000">
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-indigo-900 text-white py-6 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <p>&copy; 2025 Informasi Kesihatan. Semua hak cipta dilindungi.</p>
    </div>
  </footer>

  <script>
    AOS.init(); // Initialize AOS
  </script>

</body>
</html>
