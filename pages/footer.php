<?php $current_year = date('Y'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex flex-col min-h-screen">

  <!-- Main content -->
  <div class="flex-grow">
    <!-- Your page content here -->
  </div>

  <!-- Footer -->
  <footer class="h-32 w-full py-5 flex flex-col gap-4 items-center justify-center">
    <hr class="w-full border-t border-gray-300 my-4" />
    <div class="flex gap-4 text-slate-600 text-center">
      <p>@Klinik Kesihatan Besut, Terengganu <?php echo $current_year; ?></p>
    </div>
  </footer>

</body>
</html>
