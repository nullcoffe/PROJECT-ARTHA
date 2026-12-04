<<<<<<< HEAD
<?php require_once __DIR__ . '/../assets/cache-busting.php'; ?>
=======

<?php
require_once __DIR__ . '/../assets/cache-busting.php';
require_once '../../backend/api/middleware/auth.php';

artha_require_page_role(['pemilik']);
?>
>>>>>>> origin/BF

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Prioritas Penambahan Stok | ARTHA</title>

    <!-- Shared CSS -->
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/shared/variables.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/shared/reset.css') ?>">

    <!-- Web CSS -->
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/web/layout.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/web/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/web/header.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/web/pemilik/prioritasStok.css') ?>">

    <!-- Mobile CSS -->
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/layout.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/header.css') ?>">
<<<<<<< HEAD
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/pemilik/prioritasStok.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/shared/notificationPopup.css') ?>">

=======

    <link rel="stylesheet" href="<?= artha_asset('../assets/css/mobile/pemilik/prioritasStok.css') ?>">
    <link rel="stylesheet" href="<?= artha_asset('../assets/css/shared/notificationPopup.css') ?>">
>>>>>>> origin/BF
</head>

<body>

<<<<<<< HEAD
    <!-- Kontrol sidebar -->
    <input type="checkbox"
           id="sidebar-toggle"
           class="sidebar-checkbox"
           aria-label="Buka sidebar">
=======
    <!-- Kontrol Sidebar -->
    <input
        type="checkbox"
        id="sidebar-toggle"
        class="sidebar-checkbox"
        aria-label="Buka sidebar"
    >
>>>>>>> origin/BF

    <div class="dashboard-layout">

        <!-- Sidebar Pemilik -->
        <aside class="sidebar">

<<<<<<< HEAD
            <!-- Brand -->
=======
>>>>>>> origin/BF
            <div class="sidebar-brand">

                <div class="brand-left">

<<<<<<< HEAD
                    <img src="<?= artha_asset('../assets/images/Logo.svg') ?>"
                         alt="Logo ARTHA"
                         class="brand-logo">
=======
                    <img
                        src="<?= artha_asset('../assets/images/Logo.svg') ?>"
                        alt="Logo ARTHA"
                        class="brand-logo"
                    >
>>>>>>> origin/BF

                    <span class="brand-title">ARTHA</span>

                </div>

<<<<<<< HEAD
                <label for="sidebar-toggle"
                       class="close-sidebar-btn"
                       aria-label="Tutup sidebar">

                    <img src="<?= artha_asset('../assets/icons/actions/cancel.svg') ?>"
                         alt="">

=======
                <label
                    for="sidebar-toggle"
                    class="close-sidebar-btn"
                    aria-label="Tutup sidebar"
                >
                    <img
                        src="<?= artha_asset('../assets/icons/actions/cancel.svg') ?>"
                        alt=""
                    >
>>>>>>> origin/BF
                </label>

            </div>

            <!-- Menu Pemilik -->
            <nav class="sidebar-nav">

<<<<<<< HEAD
                <!-- Dashboard -->
                <a href="dashboard.php" class="nav-item">

                    <img src="<?= artha_asset('../assets/icons/sidebar/dashboard.svg') ?>"
                         alt=""
                         class="nav-icon">
=======
                <a href="dashboard.php" class="nav-item">

                    <img
                        src="<?= artha_asset('../assets/icons/sidebar/dashboard.svg') ?>"
                        alt=""
                        class="nav-icon"
                    >
>>>>>>> origin/BF

                    <span>Dashboard</span>

                </a>

<<<<<<< HEAD
                <!-- Laporan -->
                <a href="laporan.php" class="nav-item">

                    <img src="<?= artha_asset('../assets/icons/sidebar/laporan.svg') ?>"
                         alt=""
                         class="nav-icon">
=======
                <a href="laporan.php" class="nav-item">

                    <img
                        src="<?= artha_asset('../assets/icons/sidebar/laporan.svg') ?>"
                        alt=""
                        class="nav-icon"
                    >
>>>>>>> origin/BF

                    <span>Laporan</span>

                </a>

<<<<<<< HEAD
                <!-- Analisis Apriori -->
                <a href="analisisApriori.php" class="nav-item">

                    <img src="<?= artha_asset('../assets/icons/sidebar/analisisApriori.svg') ?>"
                         alt=""
                         class="nav-icon">
=======
                <a href="analisisApriori.php" class="nav-item">

                    <img
                        src="<?= artha_asset('../assets/icons/sidebar/analisisApriori.svg') ?>"
                        alt=""
                        class="nav-icon"
                    >
>>>>>>> origin/BF

                    <span>Analisis Apriori</span>

                </a>

<<<<<<< HEAD
                <!-- Paket Promosi -->
                <a href="paketPromosi.php" class="nav-item">

                    <img src="<?= artha_asset('../assets/icons/sidebar/paketPromosi.svg') ?>"
                         alt=""
                         class="nav-icon">
=======
                <a href="paketPromosi.php" class="nav-item">

                    <img
                        src="<?= artha_asset('../assets/icons/sidebar/paketPromosi.svg') ?>"
                        alt=""
                        class="nav-icon"
                    >
>>>>>>> origin/BF

                    <span>Paket Promosi</span>

                </a>

<<<<<<< HEAD
                <!-- Prioritas Stok -->
                <a href="prioritasStok.php"
                   class="nav-item active"
                   aria-current="page">

                    <img src="<?= artha_asset('../assets/icons/sidebar/prioritasStok.svg') ?>"
                         alt=""
                         class="nav-icon">
=======
                <a
                    href="prioritasStok.php"
                    class="nav-item active"
                    aria-current="page"
                >

                    <img
                        src="<?= artha_asset('../assets/icons/sidebar/prioritasStok.svg') ?>"
                        alt=""
                        class="nav-icon"
                    >
>>>>>>> origin/BF

                    <span>Prioritas Stok</span>

                </a>

<<<<<<< HEAD
                <!-- Keluar -->
                <a href="../logout.php" class="nav-item logout">

                    <img src="<?= artha_asset('../assets/icons/actions/logout.svg') ?>"
                         alt=""
                         class="nav-icon">
=======
                <a href="../logout.php" class="nav-item logout">

                    <img
                        src="<?= artha_asset('../assets/icons/actions/logout.svg') ?>"
                        alt=""
                        class="nav-icon"
                    >
>>>>>>> origin/BF

                    <span>Keluar</span>

                </a>

            </nav>

        </aside>

        <!-- Hamburger Mobile -->
<<<<<<< HEAD
        

        <!-- Overlay Sidebar -->
        <label for="sidebar-toggle"
               class="sidebar-overlay"
               aria-label="Tutup sidebar">
        </label>
=======
        <label
            for="sidebar-toggle"
            class="hamburger-btn"
            aria-label="Buka sidebar"
        >
            <img
                src="<?= artha_asset('../assets/icons/actions/hamburger.svg') ?>"
                alt=""
            >
        </label>

        <!-- Overlay Sidebar -->
        <label
            for="sidebar-toggle"
            class="sidebar-overlay"
            aria-label="Tutup sidebar"
        ></label>
>>>>>>> origin/BF

        <!-- Konten Utama -->
        <main class="main-content">

            <!-- Header -->
            <header class="dashboard-header">

<<<<<<< HEAD
                <div class="header-left"><label for="sidebar-toggle"
               class="hamburger-btn"
               aria-label="Buka sidebar">

            <img src="<?= artha_asset('../assets/icons/actions/hamburger.svg') ?>"
                 alt="">

        </label><h1>Prioritas Penambahan Stok</h1></div>
=======
                <h1>Prioritas Penambahan Stok</h1>
>>>>>>> origin/BF

                <div class="header-right">

                    <div class="user-profile">

                        <div class="profile-circle">

<<<<<<< HEAD
                            <img src="<?= artha_asset('../assets/icons/header/profile.svg') ?>"
                                 alt="">
=======
                            <img
                                src="<?= artha_asset('../assets/icons/header/profile.svg') ?>"
                                alt=""
                            >
>>>>>>> origin/BF

                        </div>

                        <span>Pemilik</span>

                    </div>

                </div>

            </header>

            <!-- Konten Halaman -->
            <div class="page-container">

                <main class="owner-stock-content">

                    <!-- Statistik Stok -->
                    <section class="stock-statistics">

<<<<<<< HEAD
                        <!-- Produk Prioritas -->
=======
>>>>>>> origin/BF
                        <article class="stock-stat-card">

                            <p>Produk Prioritas</p>

<<<<<<< HEAD
                            <h2>0</h2>

                        </article>

                        <!-- Di Bawah Minimum -->
=======
                            <h2 id="stat-priority">0</h2>

                        </article>

>>>>>>> origin/BF
                        <article class="stock-stat-card">

                            <p>Dibawah minimum</p>

<<<<<<< HEAD
                            <h2></h2>

                        </article>

                        <!-- Item Dipantau -->
=======
                            <h2 id="stat-below-minimum">0</h2>

                        </article>

>>>>>>> origin/BF
                        <article class="stock-stat-card">

                            <p>Item dipantau</p>

<<<<<<< HEAD
                            <h2>0</h2>
=======
                            <h2 id="stat-monitored">0</h2>
>>>>>>> origin/BF

                        </article>

                    </section>

                    <!-- Tabel Prioritas Stok -->
                    <section class="stock-table-card">

                        <div class="stock-table-wrapper">

                            <table class="stock-table">

                                <thead>

                                    <tr>

                                        <th>Produk</th>

                                        <th>Stok</th>

                                        <th>Batas minimum</th>

                                        <th>Prioritas</th>

                                    </tr>

                                </thead>

<<<<<<< HEAD
                                <tbody>

                                    <tr>
                                        <td colspan="4" style="text-align:center; padding:25px;">
=======
                                <tbody id="priority-stock-body">

                                    <tr>
                                        <td colspan="4" class="empty-state-cell">
>>>>>>> origin/BF
                                            Memuat data prioritas stok...
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </section>

                </main>

            </div>

        </main>

    </div>

    <!-- Popup ARTHA -->
<<<<<<< HEAD
    <script src="<?= artha_asset('../assets/js/shared/popup.js') ?>" defer></script>

    <!-- JavaScript halaman -->
    <script src="<?= artha_asset('../assets/js/pemilik/prioritas-stok.js') ?>" defer></script>

    <!-- Navigasi dan logout -->
    <script src="<?= artha_asset('../assets/js/navigation.js') ?>" defer></script>

</body>
</html>
=======
    <script
        src="<?= artha_asset('../assets/js/shared/popup.js') ?>"
        defer
    ></script>

    <!-- JavaScript Prioritas Stok -->
    <script
        src="<?= artha_asset('../assets/js/pemilik/prioritas-stok.js') ?>"
        defer
    ></script>

    <!-- Navigasi -->
    <script
        src="<?= artha_asset('../assets/js/navigation.js') ?>"
        defer
    ></script>

</body>
</html>
>>>>>>> origin/BF
