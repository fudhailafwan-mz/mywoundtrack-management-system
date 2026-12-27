<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton+SC&family=Bebas+Neue&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Patua+One&family=Permanent+Marker&family=Spicy+Rice&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <title>Jenis Luka dan Cara Merawatnya</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Ubuntu';
        }

        body {
            background-color: rgb(165, 128, 26);
            color: #333;
        }

        h1 {
            font-size: 1.8em;
            margin-bottom: 10px;
        }

        .header-luka {
            padding-top: 30px;
            text-align: center;
        }

        .article-container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 1.5em;
            margin-bottom: 15px;
            padding: 10px;
            background-color: rgb(73, 57, 192);
            color: #ffffff;
            border-radius: 5px;
        }

        p {
            line-height: 1.8;
            font-size: 1.1em;
            margin-bottom: 20px;
        }

        ul {
            margin-left: 20px;
            margin-bottom: 20px;
            list-style-type: disc;
        }

        li {
            font-size: 1.1em;
            margin-bottom: 10px;
        }

        .tips {
            background-color: #f7fbff;
            border: 1px solid #d6e9f9;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .tip-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #34495e;
        }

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

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .article-container {
                padding: 20px;
            }

            h1 {
                font-size: 1.5em;
            }

            h2 {
                font-size: 1.2em;
            }

            p, li {
                font-size: 1em;
            }

            .back {
                width: 100%;
                margin-left: 0;
                text-align: center;
            }
        }

        /* Small screen responsiveness */
        @media (max-width: 480px) {
            h1 {
                font-size: 1.2em;
            }

            .back {
                font-size: 1.1em;
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body style="background-color: #f6f4ef;">
<?php include './header.php'; ?>

    <header class="header-luka">
        <h1>Jenis Luka dan Cara Merawatnya</h1>
        <p>Informasi penting tentang cara merawat luka untuk penyembuhan yang cepat dan efektif.</p>
    </header>

    <div class="article-container">
        <div class="section">
            <h2>Luka Terbuka</h2>
            <p>Luka terbuka terjadi ketika kulit rusak, yang memungkinkan kontak dengan udara. Jenis luka terbuka meliputi:</p>
            <ul>
                <li><strong>Abrasi</strong>: Luka ringan akibat gesekan kasar.</li>
                <li><strong>Luka Sayatan</strong>: Luka yang diakibatkan oleh benda tajam, seperti pisau.</li>
                <li><strong>Luka Robek</strong>: Luka akibat benturan keras dengan benda tumpul.</li>
                <li><strong>Luka Gigitan</strong>: Luka yang disebabkan oleh gigitan hewan atau manusia.</li>
            </ul>
            <div class="tips">
                <p class="tip-title">Cara Merawat:</p>
                <ul>
                    <li>Bersihkan dengan air dan sabun untuk menghilangkan kotoran.</li>
                    <li>Tutup dengan perban steril untuk melindungi luka dari infeksi.</li>
                    <li>Gunakan salep antibiotik jika diperlukan untuk mencegah infeksi.</li>
                </ul>
            </div>
        </div>

        <div class="section">
            <h2>Luka Tertutup</h2>
            <p>Luka tertutup terjadi ketika jaringan internal rusak tanpa merusak kulit. Memar adalah contoh luka tertutup yang umum.</p>
            <div class="tips">
                <p class="tip-title">Cara Merawat:</p>
                <ul>
                    <li>Kompres area luka dengan es untuk mengurangi pembengkakan.</li>
                    <li>Istirahatkan area yang terluka untuk mencegah cedera lebih lanjut.</li>
                    <li>Perhatikan gejala pendarahan internal dan konsultasikan dengan dokter jika diperlukan.</li>
                </ul>
            </div>
        </div>

        <div class="section">
            <h2>Luka Akut</h2>
            <p>Luka akut adalah luka yang sembuh dengan cepat, biasanya dalam waktu beberapa hari. Contoh luka akut meliputi lecet dan luka sayatan ringan.</p>
            <div class="tips">
                <p class="tip-title">Cara Merawat:</p>
                <ul>
                    <li>Bersihkan luka segera dengan air dan sabun ringan.</li>
                    <li>Tutup dengan perban steril untuk mencegah infeksi.</li>
                    <li>Perhatikan tanda-tanda infeksi, seperti kemerahan atau nanah.</li>
                </ul>
            </div>
        </div>

        <div class="section">
            <h2>Luka Kronis</h2>
            <p>Luka kronis adalah luka yang sulit sembuh atau kambuh secara berkala. Biasanya, luka jenis ini membutuhkan perawatan yang lebih intensif.</p>
            <div class="tips">
                <p class="tip-title">Cara Merawat:</p>
                <ul>
                    <li>Pastikan luka tetap bersih dan terjaga kebersihannya.</li>
                    <li>Gunakan salep atau krim sesuai anjuran dokter untuk mempercepat penyembuhan.</li>
                    <li>Perhatikan pola makan dan kesehatan tubuh untuk mendukung proses penyembuhan.</li>
                </ul>
            </div>
        </div>

        <a href="../pages/home.php" class="back">Kembali ke Halaman Utama</a>
    </div>

    <footer>
        <p>&copy; 2025 Informasi Kesihatan. Semua hak cipta dilindungi.</p>

        <style>
            footer {
            text-align: center;
            padding: 20px;
            background-color: rgb(56, 82, 187);
            color: white;
            margin-top: 40px;
        }
        </style>
    </footer>

</body>
</html>
