<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <title>WoundsCare Dashboard</title>
</head>
<body class="font-[Poppins] bg-gray-400 min-h-screen">

  <!-- Hamburger Button (Mobile) -->
  <button id="toggleSidebar" class="fixed top-4 left-4 z-50 text-white bg-blue-900 p-2 rounded-md md:hidden">
    <ion-icon name="menu-outline" class="text-2xl"></ion-icon>
  </button>

  <!-- Sidebar -->
  <div id="sidebar" class="fixed top-0 left-0 w-64 h-full bg-blue-900 text-white transition-all duration-300 z-40 -translate-x-full md:translate-x-0">
    <div class="flex items-center gap-3 px-6 py-6">
      <img src="../assets/imgs/hospital-logo.png" alt="Logo" class="w-8 h-8" />
      <span class="text-xl font-semibold">WoundsCare</span>
    </div>
    <ul class="space-y-2 px-4">
      <li>
        <a href="index.php" class="flex items-center px-4 py-3 rounded-md hover:bg-white hover:text-blue-900 transition">
          <ion-icon name="home-outline" class="text-xl mr-3"></ion-icon>
          <span>Dashboard</span>
        </a>
      </li>
      <li>
        <a href="patient-management.php" class="flex items-center px-4 py-3 rounded-md hover:bg-white hover:text-blue-900 transition">
          <ion-icon name="medkit-outline" class="text-xl mr-3"></ion-icon>
          <span>Patients</span>
        </a>
      </li>
      <li>
        <a href="doctor-management.php" class="flex items-center px-4 py-3 rounded-md hover:bg-white hover:text-blue-900 transition">
          <ion-icon name="person-circle-outline" class="text-xl mr-3"></ion-icon>
          <span>Doctors</span>
        </a>
      </li>
      <li>
        <a href="appointment-management.php" class="flex items-center px-4 py-3 rounded-md hover:bg-white hover:text-blue-900 transition">
          <ion-icon name="calendar-outline" class="text-xl mr-3"></ion-icon>
          <span>Appointment</span>
        </a>
      </li>
      
      <li>
        <a href="#" onclick="openLogoutModal(); return false;" class="flex items-center px-4 py-3 rounded-md hover:bg-white hover:text-red-500 transition">
          <ion-icon name="log-out-outline" class="text-xl mr-3"></ion-icon>
          <span>Sign Out</span>
        </a>
      </li>
    </ul>
  </div>

  <!-- Model Content -->
  <div class="md:pl-64 pt-6 px-4">  
  <!-- Logout Confirmation Modal -->
  <div id="logoutModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-xl shadow-xl p-6 w-11/12 max-w-sm mx-4 text-center animate-fade-in transition-all duration-300">
      <h2 class="text-lg md:text-xl font-semibold text-gray-800 mb-4">Are you sure you want to logout?</h2>
      <div class="flex flex-col md:flex-row justify-center gap-4">
        <button onclick="proceedLogout()" class="bg-red-500 text-white px-5 py-2 rounded-lg hover:bg-red-600 transition">
          Confirm
        </button>
        <button onclick="closeModal()" class="bg-gray-300 text-gray-800 px-5 py-2 rounded-lg hover:bg-gray-400 transition">
          Cancel
        </button>
      </div>
    </div>
  </div>
  </div>

<!-- Add this to your <head> or <style> section -->
<style>
@keyframes fade-in {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}
.animate-fade-in {
  animation: fade-in 0.3s ease-out;
}
</style>

<!-- Simple JavaScript to control the modal -->
<script>
function openModal() {
  document.getElementById('logoutModal').classList.remove('hidden');
}

function closeModal() {
  document.getElementById('logoutModal').classList.add('hidden');
}

function proceedLogout() {
  // You can replace this with actual logout logic
  window.location.href = 'logout.php'; 
}
</script>


  <!-- Animation CSS -->
  <style>
    @keyframes fade-in {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }
    .animate-fade-in {
      animation: fade-in 0.2s ease-out;
    }
  </style>

  <!-- JavaScript -->
  <script>
    // Sidebar toggle for mobile
    document.getElementById('toggleSidebar').addEventListener('click', function () {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('-translate-x-full');
    });

    // Modal handlers
    function openLogoutModal() {
      document.getElementById("logoutModal").classList.remove("hidden");
    }

    function closeModal() {
      document.getElementById("logoutModal").classList.add("hidden");
    }

    function proceedLogout() {
      window.location.href = "../logout.php"; // Adjust path if needed
    }

    // Highlight current nav item
    const currentPath = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('#sidebar a');
    navLinks.forEach(link => {
      const linkPath = link.getAttribute('href').split('/').pop();
      if (linkPath === currentPath) {
        link.classList.add('bg-white', 'text-blue-900');
      }
    });
  </script>
</body>
</html>
