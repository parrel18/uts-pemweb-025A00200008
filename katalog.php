<?php 
declare(strict_types=1);

// Menghubungkan data dan logika ke halaman ini
require_once 'data.php';
// DISESUAIKAN: memanggil function.php (tanpa s) sesuai nama file di VS Code kamu
require_once 'functions.php'; 

// Menghitung ringkasan
$ringkasan = getRingkasanKatalog($bexa_catalog);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Layanan - Bexa Studios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <!-- DISESUAIKAN: memanggil bexa.jpg sesuai nama file gambarmu -->
        <img src="assets/bexa.jpg" alt="Logo Bexa Studios" class="logo-utama">
        <p>Pilih Paket Dokumentasi Sesuai Kebutuhanmu</p>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Profil Studio</a></li>
            <li><a href="katalog.php">Katalog Layanan</a></li>
        </ul>
    </nav>

    <main>

        <!-- Ringkasan Kalkulasi Data -->
        <section class="ringkasan-panel">
            <p>Total Paket Tersedia: <strong><?= e((string)$ringkasan['total_paket']) ?> Paket</strong></p>
            <p>Rata-rata Harga Layanan: <strong><?= formatRupiah($ringkasan['rata_rata']) ?></strong></p>
        </section>

        <section>
            <h2>Daftar Paket Fotografi</h2>
            <div class="katalog-grid">
                
                <!-- Logika FOREACH: Render kartu sebanyak jumlah array -->
                <?php foreach ($bexa_catalog as $item): ?>
                    
                    <!-- Logika IF: Tambahkan class CSS khusus jika slot habis -->
                    <?php $statusClass = $item['slot_tersedia'] ? '' : 'fully-booked'; ?>
                    
                    <article class="kartu-paket <?= $statusClass ?>">
                        <div class="kategori-badge"><?= e($item['kategori']) ?></div>
                        <h3><?= e($item['nama']) ?></h3>
                        <div class="harga">
                            <?= formatRupiah($item['harga']) ?> <span>/ sesi</span>
                        </div>
                        
                        <!-- Logika IF: Tampilkan label jika slot habis -->
                        <?php if (!$item['slot_tersedia']): ?>
                            <div class="badge-penuh">Fully Booked</div>
                        <?php endif; ?>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Bexa Studios. All rights reserved.</p>
    </footer>
</body>
</html>