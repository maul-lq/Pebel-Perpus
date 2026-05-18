<?php
/**
 * ============================================================================
 * HEAD.PHP - Standard HTML Head Component
 * ============================================================================
 *
 * Reusable head component yang wajib di-include di semua view.
 * Komponen ini menjaga agar semua halaman memiliki struktur <head> yang konsisten
 * dan tetap bekerja baik saat aplikasi dijalankan di root XAMPP maupun di subfolder
 * hosting seperti InfinityFree.
 *
 * FITUR UTAMA:
 * 1. DOCUMENT BOOTSTRAP
 *    - Membuka dokumen HTML dan tag <head>
 *    - Menyediakan meta tag standar untuk responsivitas dan kompatibilitas browser
 *
 * 2. BASE PATH RESOLUTION
 *    - Mengambil document root server dan root project saat runtime
 *    - Menormalisasi separator path agar cocok di Windows dan Linux
 *    - Menghitung relative path project terhadap document root
 *    - Menentukan base path final untuk deploy root atau subfolder
 *
 * 3. ASSET HELPER
 *    - Mengekspos helper $asset() untuk membangun URL asset secara konsisten
 *    - Menghindari hardcoded path di view lain
 *    - Menjaga CSS, JS, favicon, dan gambar tetap terhubung di semua environment
 *
 * 4. GLOBAL ASSETS
 *    - Memuat favicon aplikasi
 *    - Memuat stylesheet utama Tailwind
 *    - Menyediakan fondasi visual untuk seluruh halaman
 *
 * CONTOH PAKAI:
 * - $asset('assets/css/main.css') -> /assets/css/main.css
 * - $asset('assets/image/logo.png') -> /assets/image/logo.png
 * - Jika deploy di subfolder, path otomatis diawali nama folder project
 *
 * DEPLOYMENT SCENARIOS:
 * 1. Root deploy
 *    - Akses melalui http://localhost/
 *    - Base path bernilai kosong
 *    - Asset tetap jalan tanpa penyesuaian manual
 *
 * 2. Subfolder deploy
 *    - Akses melalui http://localhost/NamaProject/
 *    - Base path otomatis menyesuaikan nama folder
 *    - Semua asset tetap mengikuti URL project
 *
 * MAINTENANCE:
 * - Jangan ubah logika base path tanpa menguji kedua skenario deploy
 * - Jangan hardcode /assets/... di view lain jika helper ini tersedia
 * - Jika asset gagal dimuat, halaman tetap harus bisa dirender tanpa fatal error
 *
 * SECURITY:
 * - Semua URL asset dibungkus htmlspecialchars(..., ENT_QUOTES)
 * - Mencegah injeksi atribut pada tag HTML
 * - Tetap aman walau path diproses dari runtime environment
 */

$docRootFs = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : null;
$projectRootFs = realpath(dirname(__DIR__, 2));
$basePath = '';

if ($docRootFs !== false && $projectRootFs !== false) {
    // Normalisasi separator supaya perbandingan path tidak gagal di Windows.
    $docRootNorm = str_replace('\\', '/', $docRootFs);
    $projectRootNorm = str_replace('\\', '/', $projectRootFs);

    // Jika project berada di bawah document root, ambil relative path-nya.
    if (strpos($projectRootNorm, $docRootNorm) === 0) {
        $basePath = substr($projectRootNorm, strlen($docRootNorm));
    }
}

// Normalisasi base path agar helper asset konsisten di semua environment.
// Hasilnya akan menjadi '' untuk root deploy atau '/nama-subfolder' untuk deploy di folder lain.
$basePath = '/' . ltrim($basePath, '/');

// Helper global untuk membangun URL asset secara aman dan konsisten.
// Dipakai di seluruh view agar URL asset tidak bergantung pada lokasi deploy manual.
$asset = function ($path) use ($basePath) {
    return preg_replace('#/+#', '/', $basePath . '/' . ltrim((string) $path, '/'));
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Metadata dasar, favicon, dan stylesheet global dipasang di semua halaman. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=7">
    <link rel="shortcut icon" href="<?= htmlspecialchars($asset('favicon.ico'), ENT_QUOTES) ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= htmlspecialchars($asset('assets/css/main.css'), ENT_QUOTES) ?>">