<?php require_once __DIR__ . '/../assets/cache-busting.php'; ?>
<?php

// Memuat sistem session dan pemeriksaan role
require_once '../../backend/api/middleware/auth.php';

// Hanya pengguna dengan role Kasir yang boleh mengakses halaman ini
artha_require_page_role(['kasir']);

// Mencegah halaman tetap tampil dari cache setelah logout
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFFDF0">

    <title>Dashboard Kasir | ARTHA</title>

    <!-- CSS utama -->
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/shared/variables.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/shared/reset.css') ?>">

    <!-- CSS tampilan desktop -->
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/web/layout.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/web/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/web/header.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/web/kasir/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/web/popupProfil.css') ?>">

    <!-- CSS tampilan mobile -->
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/layout.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/header.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/kasir/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/popupProfil.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/shared/notificationPopup.css') ?>">
</head>

<body class="cashier-page">

    <!-- Kontrol popup profil -->
    <input type="checkbox" id="profile-popup-toggle" class="profile-popup-toggle">

    <!-- Popup profil Kasir -->
    <div class="profile-popup-overlay">

        <label for="profile-popup-toggle"
            class="profile-popup-backdrop"
            aria-label="Tutup popup profil">
        </label>

        <section class="profile-popup"
            role="dialog"
            aria-modal="true"
            aria-labelledby="profile-popup-title">

            <div class="profile-popup-header">

                <h2 id="profile-popup-title">
                    Profil Pengguna
                </h2>

                <label for="profile-popup-toggle"
                    class="profile-popup-close"
                    aria-label="Tutup popup">

                    <img src="<?= artha_asset('../assets/icons/actions/cancel.svg') ?>"
                        alt=""
                        aria-hidden="true"
                        class="popup-close-icon">

                </label>

            </div>

            <!-- Informasi akun Kasir -->
            <div class="profile-user-info">

                <div class="profile-avatar">
<<<<<<< HEAD
                    <img src="<?= artha_asset('../assets/icons/header/profile.svg') ?>" alt="Ikon pengguna">
=======
                    <img
                        src="<?= artha_asset('../assets/icons/header/profile.svg') ?>"
                        alt="Ikon pengguna"
                    >
>>>>>>> origin/BF
                </div>

                <div class="profile-user-detail">

<<<<<<< HEAD
                    <strong>Nama Pengguna</strong>

                    <span>username</span>

                    <small class="profile-role">
=======
                    <strong id="profile-full-name">
                        Memuat nama pengguna...
                    </strong>

                    <span id="profile-username">
                        Memuat username...
                    </span>

                    <small class="profile-role" id="profile-role">
>>>>>>> origin/BF
                        Kasir
                    </small>

                </div>

            </div>

            <div class="profile-divider"></div>

            <!-- Kontrol ubah password -->
            <input type="checkbox"
                id="password-expand"
                class="password-expand-toggle">

            <label for="password-expand" class="password-expand-label">

                <span>Ubah Password</span>

                <span class="password-chevron" aria-hidden="true"></span>

            </label>

            <!-- Form password -->
            <div class="password-expand-content">

                <form class="profile-password-form" action="#" method="post">

                    <label for="new-password">
                        Password Baru
                    </label>

                    <div class="password-input-wrapper">

                        <input
                            type="password"
                            id="new-password"
                            name="new_password"
                            placeholder="Masukkan password baru"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-visibility-toggle"
                            id="toggle-password"
                            aria-label="Lihat password"
                            aria-pressed="false">

                            <svg
                                id="password-eye-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true">

                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />

                                <circle cx="12" cy="12" r="3" />

                            </svg>

                        </button>

                    </div>

                    <button type="submit" class="profile-save-button">
                        Simpan
                    </button>

                </form>

            </div>

        </section>

    </div>

    <!-- Kontrol sidebar -->
    <input class="sidebar-checkbox" type="checkbox" id="sidebar-toggle">

    <div class="dashboard-layout">

        <!-- Sidebar Kasir -->
        <aside class="sidebar">

            <div class="sidebar-brand">

                <a href="dashboard.php" class="brand-left">

                    <img src="<?= artha_asset('../assets/images/Logo.svg') ?>"
                        class="brand-logo"
                        alt="Logo ARTHA">

                    <span class="brand-title">
                        ARTHA
                    </span>

                </a>

                <label class="sidebar-close"
                    for="sidebar-toggle"
                    aria-label="Tutup menu">

                    <img src="<?= artha_asset('../assets/icons/actions/cancel.svg') ?>"
                        alt=""
                        aria-hidden="true"
                        class="sidebar-close-icon">

                </label>

            </div>

            <!-- Menu navigasi Kasir -->
            <nav class="sidebar-nav" aria-label="Navigasi kasir">

                <a class="nav-item active"
                    href="dashboard.php"
                    aria-current="page">

                    <img class="nav-icon"
                        src="<?= artha_asset('../assets/icons/sidebar/dashboard.svg') ?>"
                        alt="">

                    <span>Dashboard</span>

                </a>

                <a class="nav-item" href="transaksiPOS.php">

                    <img class="nav-icon"
                        src="<?= artha_asset('../assets/icons/sidebar/transaksiPos.svg') ?>"
                        alt="">

                    <span>Transaksi POS</span>

                </a>

                <a class="nav-item" href="pembayaran.php">

                    <img class="nav-icon"
                        src="<?= artha_asset('../assets/icons/sidebar/pembayaran.svg') ?>"
                        alt="">

                    <span>Pembayaran</span>

                </a>

                <a class="nav-item" href="cetakStruk.php">

                    <img class="nav-icon"
                        src="<?= artha_asset('../assets/icons/sidebar/cetakStruk.svg') ?>"
                        alt="">

                    <span>Cetak Struk</span>

                </a>

                <a class="nav-item" href="cekStok.php">

                    <img class="nav-icon"
                        src="<?= artha_asset('../assets/icons/sidebar/cekStok.svg') ?>"
                        alt="">

                    <span>Cek Stok</span>

                </a>

                <!-- Keluar dari halaman Kasir -->
                <a class="nav-item logout" href="../logout.php">
                    <img class="nav-icon"
                        src="<?= artha_asset('../assets/icons/actions/logout.svg') ?>"
                        alt="">

                    <span>Keluar</span>

                </a>

            </nav>

        </aside>

        <!-- Overlay sidebar -->
        <label class="sidebar-overlay"
            for="sidebar-toggle"
            aria-label="Tutup menu">
        </label>

        <!-- Konten utama Kasir -->
        <main class="main-content">

            <!-- Header dashboard -->
            <header class="dashboard-header">

                <div class="header-left">

                    <label class="hamburger-btn"
                        for="sidebar-toggle"
                        aria-label="Buka menu">

                        <img src="<?= artha_asset('../assets/icons/actions/hamburger.svg') ?>" alt="">

                    </label>

                    <h1>Dashboard Kasir</h1>

                    <a class="mobile-brand" href="dashboard.php">

                        <img src="<?= artha_asset('../assets/images/Logo.svg') ?>" alt="">

                        <span>ARTHA</span>

                    </a>

                </div>

                <!-- Profil Kasir -->
                <div class="header-right">

                    <label for="profile-popup-toggle"
                        class="user-profile"
                        aria-label="Buka profil Kasir">

                        <div class="profile-circle">

                            <img src="<?= artha_asset('../assets/icons/header/profile.svg') ?>" alt="">

                        </div>

                        <span>Kasir</span>

                    </label>

                </div>

            </header>

            <h1 class="mobile-page-title">
                Dashboard Kasir
            </h1>

            <!-- Ringkasan data Kasir -->
            <section class="summary-cards" aria-label="Ringkasan kasir">

                <article class="summary-card">

                    <div class="summary-icon">

                        <img src="<?= artha_asset('../assets/icons/cards/penjualanhariini.svg') ?>" alt="">

                    </div>

                    <div>

                        <p>Penjualan Hari Ini</p>

                        <strong>Rp 1.25 jt</strong>

                    </div>

                </article>

                <article class="summary-card">

                    <div class="summary-icon">

                        <img src="<?= artha_asset('../assets/icons/cards/transaksihariini.svg') ?>" alt="">

                    </div>

                    <div>

                        <p>Transaksi Hari Ini</p>

                        <strong>19</strong>

                    </div>

                </article>

                <article class="summary-card">

                    <div class="summary-icon">

                        <img src="<?= artha_asset('../assets/icons/cards/totalproduktersedia.svg') ?>" alt="">

                    </div>

                    <div>

                        <p>
                            Total Produk<br>
                            Tersedia
                        </p>

                        <strong>60</strong>

                    </div>

                </article>

            </section>

            <!-- Tombol transaksi baru -->
            <a class="new-transaction" href="transaksiPOS.php">

                <img
                    src="<?= artha_asset('../assets/icons/actions/tambah.svg') ?>"
                    alt=""
                    aria-hidden="true"
                    class="button-icon">

                <span>Transaksi Baru</span>

            </a>

            <!-- Riwayat transaksi -->
            <section class="history-section">

                <div class="section-heading">

                    <h2>Riwayat Transaksi Terbaru</h2>

                    <p>Menampilkan 5 riwayat teratas</p>

                </div>

                <div class="table-wrap">

                    <table class="history-table">

                        <thead>

                            <tr>
                                <th>ID Transaksi</th>
                                <th>Waktu</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            <tr>
                                <td>TRX-0350</td>
                                <td>10:42</td>
                                <td>Rp 112.000</td>
                                <td class="status-done">Selesai</td>
                            </tr>

                            <tr>
                                <td>TRX-0349</td>
                                <td>10:35</td>
                                <td>Rp 56.000</td>
                                <td class="status-done">Selesai</td>
                            </tr>

                            <tr>
                                <td>TRX-0348</td>
                                <td>10:18</td>
                                <td>Rp 78.000</td>
                                <td class="status-done">Selesai</td>
                            </tr>

                            <tr>
                                <td>TRX-0347</td>
                                <td>10:00</td>
                                <td>Rp 92.000</td>
                                <td class="status-done">Selesai</td>
                            </tr>

                            <tr>
                                <td>TRX-0346</td>
                                <td>09:45</td>
                                <td>Rp 145.000</td>
                                <td class="status-done">Selesai</td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

    <!-- JavaScript konfigurasi -->
    <script src="<?= artha_asset('../assets/js/config.js') ?>" defer></script>
    <script src="<?= artha_asset('../assets/js/api.js') ?>" defer></script>

    <!-- JavaScript popup -->
    <script src="<?= artha_asset('../assets/js/shared/popup.js') ?>" defer></script>

    <!-- JavaScript navigasi dan profil -->
    <script src="<?= artha_asset('../assets/js/navigation.js') ?>" defer></script>
    <script src="<?= artha_asset('../assets/js/profile.js') ?>" defer></script>

    <!-- JavaScript dashboard Kasir -->
    <script src="<?= artha_asset('../assets/js/kasir/dashboard.js') ?>" defer></script>

</body>
</html>