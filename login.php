
<?php
session_start();
require_once "config/database.php";

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "
        SELECT id, nama, email, password, role
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }
        exit;
    } else {
        $error = "Email atau password yang kamu masukkan salah.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - ClassNote</title>

    <link rel="stylesheet" href="assets/css/auth.css">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="auth-wrapper">

    <!-- LEFT PANEL -->
    <aside class="auth-side">

        <a href="index.php" class="auth-logo">
            <div class="logo-icon">C</div>
            <span>Class<span>Note.</span></span>
        </a>

        <div class="side-decoration decoration-one"></div>
        <div class="side-decoration decoration-two"></div>

        <div class="auth-side-content">

            <div class="side-tag">
                <span class="tag-dot"></span>
                RUANG BELAJAR MAHASISWA
            </div>

            <h1>
                Setiap Catatan<br>
                Punya Cerita,<br>
                Setiap Ilmu<br>
                Layak Dibagikan.
            </h1>

            <p>
                Temukan wawasan baru, bagikan pengetahuan,
                dan tumbuh bersama komunitas mahasiswa
                Universitas Pamulang.
            </p>

            <div class="side-visual">
                <div class="visual-book book-one">
                    <span>NOTES</span>
                    <div class="book-lines"></div>
                </div>

                <div class="visual-book book-two">
                    <span>IDEAS</span>
                    <div class="book-lines"></div>
                </div>

                <div class="visual-paper">
                    <div class="paper-circle"></div>
                    <div class="paper-line"></div>
                    <div class="paper-line short"></div>
                    <div class="paper-line"></div>
                </div>
            </div>

        </div>

        <div class="auth-side-footer">
            <span>© <?= date('Y'); ?> ClassNote</span>
            <span>Universitas Pamulang</span>
        </div>

    </aside>

    <!-- RIGHT PANEL -->
    <main class="auth-main">

        <div class="auth-form-container">

            <a href="index.php" class="back-home">
                <span>←</span> Kembali ke Beranda
            </a>

            <div class="auth-heading">

                <div class="heading-icon">✦</div>

                <span class="form-label">
                    SELAMAT DATANG KEMBALI
                </span>

                <h2>Senang melihatmu lagi.</h2>

                <p>
                    Masuk ke akunmu dan lanjutkan perjalanan belajarmu.
                </p>

            </div>

            <?php if (isset($_GET['registered'])): ?>
                <div class="alert-success">
                    <span>✓</span>
                    Pendaftaran berhasil! Silakan masuk menggunakan akunmu.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert-error">
                    <span>!</span>
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nama@email.com"
                            value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>"
                            autocomplete="email"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="input-wrapper">
                        <span class="input-icon">⌑</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-button">
                    <span>Masuk ke Akun</span>
                    <span class="button-arrow">→</span>
                </button>

            </form>

            <div class="auth-switch">
                Belum menjadi bagian dari ClassNote?
                <a href="register.php">Buat akun</a>
            </div>

            <div class="auth-divider">
                <span></span>
                <small>CLASSNOTE COMMUNITY</small>
                <span></span>
            </div>

            <div class="auth-security">
                <span class="security-icon">✓</span>
                <div>
                    <strong>Ruang belajar yang aman</strong>
                    <p>Akun dan informasi kamu dilindungi.</p>
                </div>
            </div>

        </div>

        <div class="main-footer">
            Belajar bersama, berkembang bersama.
        </div>

    </main>

</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const button = document.querySelector('.toggle-password');

    if (password.type === 'password') {
        password.type = 'text';
        button.textContent = 'Sembunyikan';
        button.setAttribute('aria-label', 'Sembunyikan password');
    } else {
        password.type = 'password';
        button.textContent = 'Lihat';
        button.setAttribute('aria-label', 'Tampilkan password');
    }
}
</script>

</body>
</html>
