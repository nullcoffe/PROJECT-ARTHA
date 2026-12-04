<<<<<<< HEAD
document.addEventListener("DOMContentLoaded", function () {
=======

document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    // ==========================================
    // ELEMEN POPUP PROFIL
    // ==========================================

    const popupToggle = document.getElementById("profile-popup-toggle");

    const fullNameElement = document.getElementById("profile-full-name");
    const usernameElement = document.getElementById("profile-username");
    const roleElement = document.getElementById("profile-role");

    // ==========================================
    // ELEMEN UBAH PASSWORD
    // ==========================================
>>>>>>> origin/BF

    const passwordInput = document.getElementById("new-password");
    const toggleButton = document.getElementById("toggle-password");
    const eyeIcon = document.getElementById("password-eye-icon");
<<<<<<< HEAD

    const popupToggle = document.getElementById("profile-popup-toggle");
    const passwordExpand = document.getElementById("password-expand");

    const passwordForm = document.querySelector(".profile-password-form");
    const passwordFeedback = document.getElementById("password-feedback");

    if (!passwordInput || !passwordForm) {
        console.error("Form password tidak ditemukan.");
        return;
    }

    // Mengatur tampilan pesan
    function showFeedback(message, type) {

=======
    const passwordExpand = document.getElementById("password-expand");
    const passwordForm = document.querySelector(".profile-password-form");
    const passwordFeedback = document.getElementById("password-feedback");

    // ==========================================
    // MENGAMBIL DATA PROFIL PENGGUNA
    // ==========================================

    async function loadProfile() {
        if (!fullNameElement || !usernameElement || !roleElement) {
            return;
        }

        if (
            !window.ARTHA_API ||
            typeof window.ARTHA_API.get !== "function"
        ) {
            fullNameElement.textContent = "Data pengguna tidak tersedia";
            usernameElement.textContent = "-";
            roleElement.textContent = "-";
            return;
        }

        try {
            const response = await window.ARTHA_API.get("me");

            const user = response.data || {};

            // Menampilkan nama lengkap
            fullNameElement.textContent =
                user.nama_lengkap || "Nama tidak tersedia";

            // Menampilkan username
            usernameElement.textContent =
                user.nama_pengguna || "Username tidak tersedia";

            // Menyesuaikan tampilan role
            const roleLabels = {
                admin: "Admin",
                kasir: "Kasir",
                pemilik: "Pemilik"
            };

            const normalizedRole = String(user.peran || "").toLowerCase();

            roleElement.textContent =
                roleLabels[normalizedRole] || user.peran || "-";

        } catch (error) {
            console.error("Gagal mengambil profil pengguna:", error);

            fullNameElement.textContent = "Gagal memuat nama pengguna";
            usernameElement.textContent = "-";
            roleElement.textContent = "-";
        }
    }

    // Memuat profil ketika halaman dibuka
    loadProfile();

    // ==========================================
    // JIKA FORM PASSWORD TIDAK TERSEDIA
    // ==========================================

    if (!passwordInput || !passwordForm) {
        return;
    }

    // ==========================================
    // PESAN UMPAN BALIK
    // ==========================================

    function showFeedback(message, type) {
>>>>>>> origin/BF
        if (!passwordFeedback) {
            alert(message);
            return;
        }

        passwordFeedback.textContent = message;
        passwordFeedback.className = "password-feedback " + type;
    }

<<<<<<< HEAD
    // Ikon password terlihat
=======
    // ==========================================
    // IKON LIHAT PASSWORD
    // ==========================================

>>>>>>> origin/BF
    const eyeVisible = `
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
        <circle cx="12" cy="12" r="3"/>
    `;

<<<<<<< HEAD
    // Ikon password tersembunyi
=======
>>>>>>> origin/BF
    const eyeHidden = `
        <path d="M3 3l18 18"/>
        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-3.1 3.8"/>
        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
    `;

<<<<<<< HEAD
    // Mengatur visibilitas password
    function updatePasswordVisibility(visible) {

        passwordInput.type = visible ? "text" : "password";

        if (toggleButton) {

=======
    function updatePasswordVisibility(visible) {
        passwordInput.type = visible ? "text" : "password";

        if (toggleButton) {
>>>>>>> origin/BF
            toggleButton.setAttribute(
                "aria-pressed",
                String(visible)
            );

            toggleButton.setAttribute(
                "aria-label",
                visible ? "Sembunyikan password" : "Lihat password"
            );
        }

        if (eyeIcon) {
            eyeIcon.innerHTML = visible ? eyeVisible : eyeHidden;
        }
    }

<<<<<<< HEAD
    // Event klik tombol tampilkan password
    if (toggleButton && eyeIcon) {

        toggleButton.addEventListener("click", function () {

            const isVisible = passwordInput.type === "text";

            updatePasswordVisibility(!isVisible);

        });
    }

    // Validasi form password
    passwordForm.noValidate = true;

    passwordForm.addEventListener("submit", function (event) {

        event.preventDefault();

        const newPassword = passwordInput.value;

        // Validasi password kosong
        if (newPassword.trim() === "") {

=======
    // ==========================================
    // EVENT TOMBOL LIHAT PASSWORD
    // ==========================================

    if (toggleButton && eyeIcon) {
        toggleButton.addEventListener("click", function () {
            updatePasswordVisibility(
                passwordInput.type !== "text"
            );
        });
    }

    // ==========================================
    // VALIDASI FORM PASSWORD
    // ==========================================

    passwordForm.noValidate = true;

    passwordForm.addEventListener("submit", function (event) {
        event.preventDefault();

        if (passwordInput.value.trim() === "") {
>>>>>>> origin/BF
            showFeedback(
                "Password baru wajib diisi.",
                "error"
            );

            passwordInput.focus();
            return;
        }

<<<<<<< HEAD
        // Validasi input berhasil, tetapi belum disimpan
        showFeedback(
            "Password berhasil diubah!.",
            "info"
        );

        console.log("Validasi form ubah password berhasil.");

    });

    // Menghapus pesan ketika pengguna mengetik
    passwordInput.addEventListener("input", function () {

=======
        showFeedback(
            "Validasi password berhasil. Fitur penyimpanan password belum diaktifkan.",
            "info"
        );
    });

    // ==========================================
    // MEMBERSIHKAN PESAN VALIDASI
    // ==========================================

    passwordInput.addEventListener("input", function () {
>>>>>>> origin/BF
        if (passwordFeedback) {
            passwordFeedback.textContent = "";
            passwordFeedback.className = "password-feedback";
        }
<<<<<<< HEAD

    });

    // Reset ketika popup profil ditutup
    if (popupToggle) {

        popupToggle.addEventListener("change", function () {

            if (!this.checked) {

=======
    });

    // ==========================================
    // RESET FORM SAAT POPUP DITUTUP
    // ==========================================

    if (popupToggle) {
        popupToggle.addEventListener("change", function () {
            if (!this.checked) {
>>>>>>> origin/BF
                passwordInput.value = "";

                updatePasswordVisibility(false);

                if (passwordExpand) {
                    passwordExpand.checked = false;
                }

                if (passwordFeedback) {
                    passwordFeedback.textContent = "";
                    passwordFeedback.className = "password-feedback";
                }
<<<<<<< HEAD

            }

        });
    }

    // Kondisi awal
    updatePasswordVisibility(false);

    console.log("Profile.js berhasil dimuat.");

});
=======
            }
        });
    }

    updatePasswordVisibility(false);

    console.log("Profile.js berhasil dimuat.");
});
>>>>>>> origin/BF
