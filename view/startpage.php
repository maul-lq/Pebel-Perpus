<?php
/**
 * ============================================================================
 * STARTPAGE.PHP - Landing Page View
 * ============================================================================
 *
 * Halaman pembuka untuk pengunjung yang belum login.
 * Ini adalah titik masuk utama aplikasi BookEZ sebelum user memilih login
 * atau register.
 *
 * FITUR HALAMAN:
 * 1. BRANDING UTAMA
 *    - Menampilkan logo aplikasi
 *    - Menampilkan judul sambutan dan deskripsi singkat
 *    - Menjaga identitas visual BookEZ tetap langsung dikenali
 *
 * 2. PRIMARY CALL TO ACTION
 *    - Tombol LOG IN untuk masuk ke halaman autentikasi
 *    - Tombol REGISTER untuk menuju form pendaftaran akun baru
 *    - Semua navigasi tombol diproses oleh assets/js/startpage.js
 *
 * 3. VISUAL SECONDARY PANEL
 *    - Panel kanan hanya tampil di desktop
 *    - Berisi elemen visual dekoratif untuk memperkuat branding
 *    - Tidak mengganggu aksi utama pengguna
 *
 * 4. RESPONSIVE LAYOUT
 *    - Mobile: satu kolom penuh agar fokus ke aksi utama
 *    - Desktop: dua kolom dengan proporsi konten dan visual sekunder
 *    - Layout tetap ringan dan mudah dipahami
 *
 * ROUTING & INTEGRATION:
 * - Dipanggil langsung saat page=home atau saat $controller bernilai null
 * - Tidak memerlukan controller khusus karena halaman ini bersifat statis
 * - Mengandalkan helper $asset() dari head.php untuk semua URL asset
 *
 * ASSET YANG TERKAIT:
 * - assets/image/logo.png untuk logo aplikasi
 * - assets/js/startpage.js untuk event klik tombol login/register
 * - assets/css/main.css dipasang otomatis dari head.php
 *
 * MAINTENANCE NOTES:
 * - Jangan menaruh query database di halaman ini
 * - Jangan menambahkan inline script atau style
 * - Jika struktur visual diubah, pastikan mobile dan desktop tetap terbaca baik
 */

require __DIR__ . '/components/head.php';
?>

<title>Selamat datang di Website Book EZ</title>
</head>

<body>
    <!-- Layout dua kolom: konten utama di kiri, panel visual promosi di kanan. -->
    <div class="flex min-h-screen overflow-hidden bg-slate-50">
        <section class="relative w-full bg-white lg:w-2/5">
            <!-- Konten utama landing page: logo, judul, deskripsi, dan tombol aksi. -->
            <div class="flex min-h-screen flex-col items-center justify-center p-12 lg:p-20">
                <div class="mb-6 flex items-center justify-center">
                    <img loading="lazy" src="<?= $asset('assets/image/logo.png') ?>" alt="BookEZ Logo" width="300" height="300">
                </div>

                <!-- Blok penjelasan singkat untuk memperkenalkan fungsi aplikasi. -->
                <div class="mb-12 text-center">
                    <h1 class="mb-4 text-4xl font-bold text-gray-900">Selamat Datang</h1>
                    <p class="text-lg text-gray-600">
                        "Pesan tempat studi pribadimu di perpustakaan dengan cepat dan mudah. Kenyamanan belajarmu dalam satu klik."
                    </p>
                </div>

                <!-- Tombol CTA utama yang diarahkan oleh assets/js/startpage.js. -->
                <div class="w-full max-w-sm">
                    <a id="btn-login" class="mb-4 block w-full rounded-full bg-blue-600 py-3 text-center font-semibold text-white shadow-lg transition duration-300 hover:bg-blue-700">
                        LOG IN
                    </a>
                    <a id="btn-register" class="mb-8 block w-full rounded-full border border-blue-600 py-3 text-center font-semibold text-blue-600 transition duration-300 hover:bg-blue-50">
                        REGISTER
                    </a>
                </div>

                <p class="absolute bottom-10 left-12 text-xs text-gray-400 lg:left-20">
                    Copyright
                </p>
            </div>
        </section>

        <!-- Panel visual sekunder untuk desktop: elemen dekoratif tanpa gangguan navigasi. -->
        <aside class="relative hidden overflow-hidden lg:block lg:w-3/5 bg-gradient-to-br from-sky-100 via-white to-emerald-100">
            <!-- Lapisan background lembut untuk memberi kedalaman visual. -->
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(56,189,248,0.18),_transparent_34%),radial-gradient(circle_at_bottom_left,_rgba(16,185,129,0.16),_transparent_30%)]"></div>
            <div class="absolute -top-24 -right-20 h-72 w-72 rounded-full bg-sky-300/30 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-emerald-300/25 blur-3xl"></div>

            <!-- Kartu promosi singkat untuk memperkuat branding di layar besar. -->
            <div class="absolute inset-0 flex items-center justify-center p-16">
                <div class="max-w-xl rounded-[2rem] border border-white/70 bg-white/75 p-10 shadow-2xl backdrop-blur-md">
                    <p class="mb-3 text-sm font-semibold uppercase tracking-[0.35em] text-sky-700">BookEZ</p>
                    <h2 class="mb-4 text-4xl font-bold leading-tight text-slate-900">Ruang baca yang tenang untuk fokus belajar.</h2>
                    <p class="text-lg leading-relaxed text-slate-600">
                        Kelola pemesanan ruang perpustakaan dengan alur yang cepat, jelas, dan responsif.
                    </p>
                    <div class="mt-8 grid grid-cols-3 gap-3">
                        <div class="h-24 rounded-2xl bg-sky-200/70"></div>
                        <div class="h-24 rounded-2xl bg-slate-200/80"></div>
                        <div class="h-24 rounded-2xl bg-emerald-200/70"></div>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Script eksternal untuk mengarahkan tombol login dan register. -->
    <script src="<?= $asset('assets/js/startpage.js') ?>" defer></script>
</body>

</html>