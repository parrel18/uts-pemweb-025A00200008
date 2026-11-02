<?php
declare(strict_types=1);

/**
 * 1. Fungsi proteksi XSS (Cross-Site Scripting)
 */
function e(string $string): string {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * 2. Fungsi format uang Rupiah
 */
function formatRupiah(int $angka): string {
    return "Rp " . number_format($angka, 0, ',', '.');
}

/**
 * 3. Fungsi ringkasan menggunakan 3 fungsi array bawaan (array_column, array_sum, count)
 */
function getRingkasanKatalog(array $katalog): array {
    $semuaHarga = array_column($katalog, 'harga');
    $totalNilai = array_sum($semuaHarga);
    $totalPaket = count($katalog);
    
    // Mencegah error division by zero jika array kosong
    $rataRata = $totalPaket > 0 ? (int)round($totalNilai / $totalPaket) : 0;
    
    return [
        'total_paket' => $totalPaket,
        'rata_rata' => $rataRata
    ];
}