<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
 
  <!-- Toastify CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css" />
  <!-- Toastify JS -->
  <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />

  <title>MYwoundTrack | Hubungi Kami</title>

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

  <!-- Main Content -->
  <main class="flex-grow py-16 px-4 sm:px-6 lg:px-8 bg-white" data-aos="fade-up" data-aos-duration="1000">
    <div class="max-w-7xl mx-auto">
      <div class="grid gap-12 lg:grid-cols-2">
        <!-- Contact Information -->
        <div class="space-y-8">
          <div class="space-y-6">
            <h2 class="pt-10 text-3xl font-bold text-gray-900">Hubungi Kami</h2>
            <p class="text-lg text-gray-600">Email, telefon ke pihak kami atau isi borang untuk sebarang pertanyaan.</p>
            
            <div class="space-y-6">
              <div class="flex items-start gap-4">
                <div class="mt-1 text-blue-600">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </div>
                <div>
                  <h3 class="text-lg font-semibold text-gray-800">Alamat</h3>
                  <p class="text-gray-600">Klinik Kesihatan Padang Luas, Jertih, 22000 Besut ,Terengganu</p>
                </div>
              </div>
              
              <div class="flex items-start gap-4">
                <div class="mt-1 text-blue-600">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                </div>
                <div>
                  <h3 class="text-lg font-semibold text-gray-800">Email</h3>
                  <p class="text-gray-600">kk_padangluas@moh.gov.my</p>
                </div>
              </div>

              <div class="space-y-6">
  <div class="flex items-start gap-4">
    <div class="mt-1 text-blue-600">
      <!-- Ikon Telefon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 5a2 2 0 012-2h1.28a2 2 0 011.78 1.09l1.13 2.26a2 2 0 01-.45 2.34L7.5 10.5a11.05 11.05 0 005.96 5.96l1.81-1.81a2 2 0 012.34-.45l2.26 1.13A2 2 0 0121 19.72V21a2 2 0 01-2 2h-.5C9.28 23 1 14.72 1 4.5V4a2 2 0 012-2z" />
      </svg>
    </div>
    <div>
      <h3 class="text-lg font-semibold text-gray-800">No. Telefon</h3>
      <p class="text-gray-600">09-2552062</p>
    </div>
  </div>
</div>


            </div>
          </div>
          
          <div class="bg-blue-50 rounded-xl p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Sokongan Pelanggan</h2>
            <p class="text-gray-700 mb-4">Pasukan sokongan kami sentiasa sedia membantu untuk menangani sebarang kebimbangan atau pertanyaan yang anda hadapi.</p>
            <p class="text-gray-700">Kami menghargai pandangan dan cadangan anda.</p>
          </div>
        </div>
      </div>
    </div>
  </main>

  

  

  <!-- Footer -->
  <footer class="bg-indigo-900 text-white py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <p>&copy; 2025 Informasi Kesihatan. Semua hak cipta dilindungi.</p>
    </div>
  </footer>

  <script>
    AOS.init(); // Initialize AOS

    // Tangkap penghantaran borang
    document.getElementById('contactForm').addEventListener('submit', function(event) {
      event.preventDefault(); // Jangan hantar borang secara biasa

      var isLoggedIn = <?php echo isset($_SESSION['patient_id']) ? 'true' : 'false'; ?>; // Semak status log masuk

      if (!isLoggedIn) {
        // Jika tidak log masuk, tunjukkan modal untuk log masuk
        var modal = new bootstrap.Modal(document.getElementById('loginModal'));
        modal.show();
      } else {
        var formData = new FormData(this);

        // Hantar borang dengan AJAX
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '../send_message.php', true);
        xhr.onload = function() {
          if (xhr.status === 200) {
            // Jika berjaya
            var modalMessage = document.getElementById('modalMessage');
            modalMessage.innerText = 'Mesej telah dihantar!';
            var modal = new bootstrap.Modal(document.getElementById('responseModal'));
            modal.show();  // Paparkan pop-up modal
            document.getElementById('contactForm').reset();  // Reset borang
          } else {
            // Jika gagal
            var modalMessage = document.getElementById('modalMessage');
            modalMessage.innerText = 'Ralat: Mesej gagal dihantar.';
            var modal = new bootstrap.Modal(document.getElementById('responseModal'));
            modal.show();  // Paparkan pop-up modal
          }
        };
        xhr.send(formData);
      }
    });
  </script>
</body>
</html>
