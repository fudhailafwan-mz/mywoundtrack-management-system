<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton+SC&family=Bebas+Neue&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Patua+One&family=Permanent+Marker&family=Spicy+Rice&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <title>Luka yang Bernanah - Cara Merawatnya</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box; 
            font-family: 'Ubuntu';
        }

        h2 {
            color: #333;
        }

        .content {
            max-width: 1000px; 
            margin: 0 auto; 
            padding: 20px;
            overflow-x: hidden; 
        }

        .section {
            background-color: rgb(255, 255, 255);
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin-bottom: 10px;
        }

        .tips {
            margin-top: 10px;
            padding: 10px;
            background-color: #e9f7e9;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .tip-title {
            font-weight: bold;
        }

    /* Styles for the image */
    .section img {
        display: block;
        margin: 0 auto;
        
        max-width: 800px; 
        height: auto; 
        border-radius: 8px; 
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
        margin-bottom: 30px;
    }


        /* Back button styling */
        .back {
            display: inline-block;
            padding: 12px 20px;
            background-color: #3498db;
            color: #fff;
            text-align: center;
            border-radius: 5px;
            font-size: 1em;
            font-weight: bold;
            transition: background-color 0.3s ease;
            text-decoration: none;
            margin-top: 20px;
            margin-left: 728px;
        }

        .back:hover {
            background-color: #fff;
            color: #3498db;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .back {
                width: 100%;
                margin-left: 0;
                text-align: center;
            }

            .content {
                padding: 10px; 
                overflow-x: hidden; 
            }

            .section img {
                width: 100%; 
                max-width: none; 
            }
        }

       
        body {
            overflow-x: hidden; 
        }

        @media (max-width: 480px) {
            .back {
                font-size: 1.1em;
                padding: 12px 15px;
            }
        }

    </style>
</head>
<body style="background-color: #f6f4ef;">
<?php include './header.php'; ?>

    <div class="content">
        
        <div class="section">
            <img src="../file-images/luka-bernanah.jpg" alt="Luka yang Bernanah">
            <h2>Luka yang Bernanah</h2>
            <p>Luka yang bernanah adalah luka yang menunjukkan tanda infeksi, dimana cairan kekuningan atau kehijauan yang kental dan berbau dapat keluar dari luka. Nanah terbentuk akibat reaksi tubuh terhadap infeksi yang disebabkan oleh bakteri atau mikroorganisme lainnya. Kondisi ini dapat terjadi pada luka terbuka maupun luka tertutup yang terinfeksi.</p>

            <p>Beberapa penyebab luka yang bernanah meliputi:</p>
            <ul>
                <li>Infeksi bakteri seperti <em>Staphylococcus aureus</em> atau <em>Streptococcus</em>.</li>
                <li>Kurangnya kebersihan luka atau perawatan yang tidak memadai.</li>
                <li>Kontaminasi dari benda yang kotor atau terkena kuman.</li>
                <li>Penyakit tertentu yang melemahkan daya tahan tubuh, seperti diabetes atau sistem kekebalan tubuh yang lemah.</li>
            </ul>

            <div class="tips">
                <p class="tip-title">Cara Merawat Luka yang Bernanah:</p>
                <ul>
                    <li>Segera bersihkan luka dengan air bersih dan sabun antiseptik.</li>
                    <li>Gunakan perban steril dan ganti perban secara berkala.</li>
                    <li>Jika nanah terus keluar, lakukan pembersihan lebih intensif dan pertimbangkan penggunaan salep antibiotik sesuai rekomendasi dokter.</li>
                    <li>Periksakan luka ke dokter untuk mendapatkan pengobatan antibiotik oral atau suntikan, jika diperlukan.</li>
                    <li>Hindari memencet atau mencoba mengeluarkan nanah secara manual untuk menghindari penyebaran infeksi.</li>
                </ul>
            </div>

            <a href="../pages/home.php" class="back">Kembali ke Halaman Utama</a>
        </div>

    </div>

    <footer>
        <p>&copy; 2025 Informasi Kesihatan. Semua hak cipta dilindungi.</p>

        <style>
            footer {
            text-align: center;
            padding: 20px;
            background-color: rgb(56, 82, 187);
            color: white;
            margin-top: auto;
        }
        </style>
    </footer>

</body>
</html>
