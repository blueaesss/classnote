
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
$nama = "";
$nim = "";
$email = "";
$fakultas = "";
$program_studi = "";
$semester = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $fakultas = trim($_POST['fakultas'] ?? '');
    $program_studi = trim($_POST['program_studi'] ?? '');
    $semester = (int)($_POST['semester'] ?? 0);
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if (
        $nama === '' || $nim === '' || $email === '' ||
        $fakultas === '' || $program_studi === ''
    ) {
        $error = "Semua data wajib diisi.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";

    } elseif ($semester < 1 || $semester > 14) {
        $error = "Semester tidak valid.";

    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";

    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";

    } else {

        $check = mysqli_prepare($conn, "
            SELECT id FROM users
            WHERE email = ? OR nim = ?
            LIMIT 1
        ");

        mysqli_stmt_bind_param($check, "ss", $email, $nim);
        mysqli_stmt_execute($check);
        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "Email atau NIM sudah terdaftar.";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, "
                INSERT INTO users
                (nama, nim, email, password, fakultas, program_studi, semester, role)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'user')
            ");

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssi",
                $nama,
                $nim,
                $email,
                $hashed_password,
                $fakultas,
                $program_studi,
                $semester
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Pendaftaran gagal. Silakan coba kembali.";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - ClassNote</title>
    <link rel="stylesheet" href="assets/css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="auth-wrapper">

    <div class="auth-side">
        <a href="index.php" class="auth-logo">
            <div class="logo-icon">C</div>
            <span>Class<span>Note.</span></span>
        </a>

        <div class="auth-side-content">
            <div class="auth-illustration">🎓</div>
            <span class="side-label">JOIN OUR COMMUNITY</span>
            <h1>Satu Catatan Kecil, Bisa Jadi Ilmu yang Besar.</h1>
            <p>Bergabunglah dengan komunitas mahasiswa UNPAM untuk berbagi dan menemukan referensi pembelajaran.</p>
        </div>

        <div class="auth-side-footer">
            © <?= date('Y'); ?> ClassNote — Universitas Pamulang
        </div>
    </div>

    <div class="auth-main">
        <div class="auth-form-container register-container">

            <a href="index.php" class="back-home">← Kembali ke Beranda</a>

            <div class="auth-heading">
                <span class="form-label">BUAT AKUN BARU</span>
                <h2>Gabung ClassNote</h2>
                <p>Lengkapi data mahasiswa untuk membuat akun.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert-error">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Nama lengkap"
                        value="<?= htmlspecialchars($nama); ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>NIM</label>
                        <input type="text" name="nim" placeholder="Nomor induk mahasiswa"
                            value="<?= htmlspecialchars($nim); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Semester</label>
                        <select name="semester" required>
                            <option value="">Pilih</option>
                            <?php for ($i = 1; $i <= 14; $i++): ?>
                                <option value="<?= $i; ?>"
                                    <?= (string)$semester === (string)$i ? 'selected' : ''; ?>>
                                    Semester <?= $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="nama@email.com"
                        value="<?= htmlspecialchars($email); ?>" required>
                </div>

                <div class="form-group">
                    <label>Fakultas</label>
                    <input type="text" name="fakultas" placeholder="Contoh: Fakultas Teknik"
                        value="<?= htmlspecialchars($fakultas); ?>" required>
                </div>

                <div class="form-group">
                    <label>Program Studi</label>
                    <input type="text" name="program_studi" placeholder="Contoh: Teknik Informatika"
                        value="<?= htmlspecialchars($program_studi); ?>" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                        placeholder="Minimal 8 karakter" minlength="8" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi"
                        placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="auth-button">
                    Buat Akun Sekarang →
                </button>

            </form>

            <div class="auth-switch">
                Sudah punya akun?
                <a href="login.php">Masuk di sini</a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
