<?php
// Check if session is already started before starting a new session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
} 

// Check if 'id' is set in the session before using it
$user_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
?>


<header class="bg-indigo-900 shadow-md fixed w-full top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center py-4">
      <!-- Logo / Brand -->
      <div class="flex items-center space-x-2">
       <img src="../file-images/logobesut.jpg" alt="logoWoundsCare" class="max-w-[180px] max-h-[80px]">
        <h2 class="text-xl md:text-2xl font-bold text-white">MYwoundTrack</h2>
      </div>

      <!-- Desktop Navigation -->
<div class="hidden md:flex items-center space-x-6">
  <nav class="flex space-x-8">
    <a href="home.php" class="text-white hover:text-indigo-400 font-medium transition-colors">Utama</a>
    <a href="content-luka.php" class="text-white hover:text-indigo-400 font-medium transition-colors">Penjagaan Luka</a>
    <a href="diabetes-info.php" class="text-white hover:text-indigo-400 font-medium transition-colors">Diabetes</a>
    <a href="aboutus.php" class="text-white hover:text-indigo-400 font-medium transition-colors">Tentang Kami</a>
    <a href="contactus.php" class="text-white hover:text-indigo-400 font-medium transition-colors">Hubungi</a>
  </nav>

  <?php if (isset($_SESSION['username'])) { ?>
    <div class="relative group">
      <button class="flex items-center space-x-2 focus:outline-none">
        <img src="../file-images/profile2.png" alt="Profile Icon" class="w-10 h-10 rounded-full">
      </button>
      <div class="absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 hidden group-hover:block bg-white z-50">
        <a href="./profile.php?id=<?php echo $user_id; ?>" class="block px-4 py-2 text-sm text-white hover:bg-white">Lihat Profil</a>
        <a href="./viewappointment.php" class="block px-4 py-2 text-sm text-white hover:bg-white">Lihat Temujanji</a>
        <a href="./viewdiary2.php" class="block px-4 py-2 text-sm text-white hover:bg-white">Diari Lukaku</a>
        <a href="../logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-white" onclick="return confirmLogout();">Logout</a>
      </div>
    </div>
  <?php } else { ?>
    <a href="./login.php" class="bg-blue-400 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">Sign In</a>
  <?php } ?>
</div>


      <!-- Mobile Menu Button -->
      <div class="md:hidden">
        <button id="menu-toggle" class="text-white focus:outline-none p-2 rounded-lg hover:bg-indigo-500 transition-colors">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-2">
      <a href="home.php" class="block px-4 py-2 text-white hover:text-blue-600 hover:bg-whiterounded-md transition-colors">Utama</a>
      <a href="content-luka.php" class="block px-4 py-2 text-white hover:text-blue-600 hover:bg-whiterounded-md transition-colors">Penjagaan Luka</a>
      <a href="diabetes-info.php" class="block px-4 py-2 text-white hover:text-blue-600 hover:bg-whiterounded-md transition-colors">Diabetes</a>
      <a href="hubungi.php" class="block px-4 py-2 text-white hover:text-blue-600 hover:bg-whiterounded-md transition-colors">Hubungi</a>
      <?php if (isset($_SESSION['username'])) { ?>
        <div class="border-t mt-2 pt-2">
          <a href="./profile.php?id=<?php echo $user_id; ?>" class="block px-4 py-2 text-white hover:text-blue-600 hover:bg-whiterounded-md transition-colors">Lihat Profil</a>
          <a href="./viewappointment.php" class="block px-4 py-2 text-white hover:text-blue-600 hover:bg-whiterounded-md transition-colors">Lihat Temujanji</a>
          <a href="./viewdiary2.php" class="block px-4 py-2 text-white hover:text-blue-600 hover:bg-whiterounded-md transition-colors">Diari Lukaku</a>
          <a href="../logout.php" class="block px-4 py-2 text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md transition-colors" onclick="return confirmLogout();">Logout</a>
        </div>
      <?php } else { ?>
        <div class="border-t mt-2 pt-2">
          <a href="./login.php" class="block px-4 py-2 bg-blue-600 text-white text-center rounded-md hover:bg-blue-700 transition-colors">Login</a>
        </div>
      <?php } ?>
    </div>
  </div>
</header>

<script>
  const toggle = document.getElementById('menu-toggle');
  const menu = document.getElementById('mobile-menu');
  let isMenuOpen = false;

  toggle.addEventListener('click', () => {
    isMenuOpen = !isMenuOpen;
    menu.classList.toggle('hidden');
    
    // Update button icon
    const icon = toggle.querySelector('svg');
    if (isMenuOpen) {
      icon.innerHTML = `
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
      `;
    } else {
      icon.innerHTML = `
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
      `;
    }
  });

  // Close mobile menu when clicking outside
  document.addEventListener('click', (e) => {
    if (!toggle.contains(e.target) && !menu.contains(e.target) && isMenuOpen) {
      menu.classList.add('hidden');
      isMenuOpen = false;
      const icon = toggle.querySelector('svg');
      icon.innerHTML = `
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
      `;
    }
  });

  function confirmLogout() {
    return confirm("Are you sure you want to logout?");
  }
</script>