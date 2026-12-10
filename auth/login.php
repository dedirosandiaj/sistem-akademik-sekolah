<?php
$pesan = $_GET["pesan"] ?? "";
$alertMessage = "";

if ($pesan === "deactive") {
    $alertMessage = "Akun Anda belum aktif. Hubungi admin sekolah untuk mengaktifkan akun.";
} elseif ($pesan === "wrong") {
    $alertMessage = "Kata sandi tidak sesuai. Periksa kembali lalu coba masuk lagi.";
} elseif ($pesan === "unregitered") {
    $alertMessage = "Username tidak ditemukan. Pastikan NIP, NIPD, atau username sudah terdaftar.";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Akademik SMK Informatika Ciputat</title>
    <link rel="stylesheet" href="../assets/css/main/app.css?v=<?= filemtime(__DIR__ . '/../assets/css/main/app.css'); ?>">
    <link rel="stylesheet" href="../assets/css/pages/auth.css?v=<?= filemtime(__DIR__ . '/../assets/css/pages/auth.css'); ?>">
    <link rel="icon" href="../assets/images/logo/logo-sek.svg" type="image/svg+xml">
    <link rel="shortcut icon" href="../assets/images/logo/favicon.png" type="image/png">
</head>

<body>
    <main class="auth-shell">
        <section class="auth-brand" aria-label="Identitas SMK Informatika Ciputat">
            <div class="auth-brand-head">
                <div class="auth-crest">
                    <img src="../assets/images/logo/logo-sek.svg" alt="Logo SMK Informatika Ciputat">
                </div>
                <div>
                    <h1 class="auth-school-name">SMK INFORMATIKA CIPUTAT</h1>
                    <p class="auth-school-sub">Sistem Informasi Akademik</p>
                </div>
            </div>

            <div class="auth-brand-body">
                <h2 class="auth-brand-title">Portal Akademik Sekolah</h2>
                <p class="auth-brand-desc">
                    Akses jadwal pelajaran, data penilaian siswa, dokumen akademik, dan informasi pembayaran SPP sekolah dalam satu portal.
                </p>
            </div>

            <div class="auth-brand-footer">
                <div class="auth-motif-rule" aria-hidden="true"></div>
                <p class="auth-brand-note">
                    Diperuntukkan bagi Siswa, Guru, Kepala Sekolah, dan Admin yang telah terdaftar.
                </p>
            </div>
        </section>

        <section class="auth-workspace" aria-label="Formulir Masuk">
            <div class="auth-card">
                <header class="auth-card-header">
                    <h2 class="auth-card-title">Masuk ke Akun</h2>
                    <p class="auth-card-subtitle">Gunakan akun sekolah yang terdaftar untuk melanjutkan.</p>
                </header>

                <?php if ($alertMessage !== "") { ?>
                    <div class="auth-alert" role="alert">
                        <svg class="auth-alert-icon" width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                            <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                        </svg>
                        <span><?= htmlspecialchars($alertMessage, ENT_QUOTES, "UTF-8"); ?></span>
                    </div>
                <?php } ?>

                <form class="auth-form" id="login-form" action="proses-login.php" method="post">
                    <div class="auth-field">
                        <label class="auth-label" for="username">Username, NIP, atau NIPD</label>
                        <div class="auth-input-wrap">
                            <input
                                id="username"
                                name="username"
                                type="text"
                                class="auth-input"
                                placeholder="Masukkan username, NIP, atau NIPD"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="auth-field">
                        <label class="auth-label" for="password">Kata Sandi</label>
                        <div class="auth-input-wrap">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="auth-input"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                class="auth-toggle-btn"
                                id="toggle-password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >
                                <svg id="icon-eye-open" width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                                    <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                                </svg>
                                <svg id="icon-eye-closed" width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" hidden>
                                    <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                                    <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                                    <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" name="submit" id="login-submit" class="auth-submit">
                        Masuk ke Sistem
                    </button>
                </form>

                <p class="auth-card-help">
                    Kendala login atau belum memiliki akses? Hubungi admin sekolah SMK Informatika Ciputat.
                </p>
            </div>
        </section>
    </main>

    <script>
        (function () {
            var passwordInput = document.getElementById("password");
            var toggleButton = document.getElementById("toggle-password");
            var eyeOpen = document.getElementById("icon-eye-open");
            var eyeClosed = document.getElementById("icon-eye-closed");
            var loginForm = document.getElementById("login-form");
            var submitButton = document.getElementById("login-submit");

            if (passwordInput && toggleButton && eyeOpen && eyeClosed) {
                toggleButton.addEventListener("click", function () {
                    var isHidden = passwordInput.type === "password";
                    passwordInput.type = isHidden ? "text" : "password";
                    toggleButton.setAttribute("aria-pressed", isHidden ? "true" : "false");
                    toggleButton.setAttribute(
                        "aria-label",
                        isHidden ? "Sembunyikan kata sandi" : "Tampilkan kata sandi"
                    );
                    eyeOpen.hidden = isHidden;
                    eyeClosed.hidden = !isHidden;
                });
            }

            if (loginForm && submitButton) {
                loginForm.addEventListener("submit", function () {
                    submitButton.setAttribute("aria-busy", "true");
                    submitButton.textContent = "Memproses masuk...";
                });
            }
        })();
    </script>
</body>

</html>
