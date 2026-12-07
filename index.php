
<?php
require_once "config/database.php";

// Mengambil materi yang sudah disetujui admin
$query = mysqli_query($conn, "
    SELECT materials.*, users.nama AS nama_pengguna
    FROM materials
    JOIN users ON materials.user_id = users.id
    WHERE materials.status = 'approved'
    ORDER BY materials.created_at DESC
    LIMIT 6
");

$jumlah_materi = mysqli_num_rows($query);

// Menghitung jumlah materi
$total_query = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM materials
    WHERE status = 'approved'
");
$total_data = mysqli_fetch_assoc($total_query);
$total_materi = $total_data['total'];

// Menghitung jumlah pengguna
$user_query = mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM users WHERE role = 'user'
");
$total_user = mysqli_fetch_assoc($user_query)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClassNote - Berbagi Ilmu, Bangun Prestasi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container nav-content">

        <a href="index.php" class="logo">
            <div class="logo-icon">C</div>
            <span>Class<span class="logo-blue">Note.</span></span>
        </a>

        <div class="nav-menu">
            <a href="index.php" class="active">Beranda</a>
            <a href="#fakultas">Fakultas</a>
            <a href="#materi">Jelajahi Materi</a>
            <a href="#tentang">Tentang Kami</a>
        </div>

        <div class="nav-actions">
            <a href="login.php" class="btn-login">Masuk</a>
            <a href="register.php" class="btn-primary nav-register">Daftar Gratis</a>
        </div>

        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
            ☰
        </button>

    </div>
</nav>


<!-- HERO SECTION -->
<section class="hero">
    <div class="container hero-content">

        <div class="hero-text">

            <div class="hero-badge">
                <span class="badge-dot"></span>
                PLATFORM BERBAGI MATERI MAHASISWA UNPAM
            </div>

            <h1>
                Temukan Ilmu,<br>
                Bagikan <span>Pengetahuan.</span>
            </h1>

            <p>
                Satu tempat untuk menemukan dan berbagi catatan,
                rangkuman, serta materi perkuliahan bersama
                mahasiswa Universitas Pamulang.
            </p>

            <form action="user/jelajahi.php" method="GET" class="search-box">
                <span class="search-icon">⌕</span>
                <input
                    type="text"
                    name="q"
                    placeholder="Cari materi, mata kuliah, atau topik..."
                >
                <button type="submit">Cari Materi</button>
            </form>

            <div class="hero-info">
                <div class="info-item">
                    <strong><?= number_format($total_materi); ?>+</strong>
                    <span>Materi tersedia</span>
                </div>

                <div class="info-divider"></div>

                <div class="info-item">
                    <strong><?= number_format($total_user); ?>+</strong>
                    <span>Mahasiswa bergabung</span>
                </div>
            </div>

        </div>

        <div class="hero-visual">

            <div class="visual-glow"></div>

            <div class="document-card main-document">
                <div class="document-top">
                    <div class="file-icon pdf">PDF</div>
                    <span class="document-tag">Materi Kuliah</span>
                </div>

                <div class="document-lines">
                    <div class="line long"></div>
                    <div class="line medium"></div>
                    <div class="line short"></div>
                </div>

                <div class="document-footer">
                    <div>
                        <strong>Catatan Perkuliahan</strong>
                        <small>Dokumen pembelajaran</small>
                    </div>
                    <span class="download-icon">↓</span>
                </div>
            </div>

            <div class="floating-card floating-one">
                <div class="floating-icon">✦</div>
                <div>
                    <strong>Berbagi Ilmu</strong>
                    <small>Belajar bersama</small>
                </div>
            </div>

            <div class="floating-card floating-two">
                <div class="floating-icon blue">✓</div>
                <div>
                    <strong>Materi Terverifikasi</strong>
                    <small>Telah diperiksa admin</small>
                </div>
            </div>

            <div class="hero-decoration decoration-one"></div>
            <div class="hero-decoration decoration-two"></div>

        </div>

    </div>
</section>


<!-- KEUNGGULAN -->
<section class="benefits">
    <div class="container benefits-grid">

        <div class="benefit-item">
            <div class="benefit-icon">📚</div>
            <div>
                <strong>Materi Terorganisir</strong>
                <p>Temukan materi berdasarkan fakultas dan mata kuliah.</p>
            </div>
        </div>

        <div class="benefit-item">
            <div class="benefit-icon">🤝</div>
            <div>
                <strong>Berbagi Pengetahuan</strong>
                <p>Bagikan catatan dan pengalaman belajar.</p>
            </div>
        </div>

        <div class="benefit-item">
            <div class="benefit-icon">⚡</div>
            <div>
                <strong>Akses Lebih Mudah</strong>
                <p>Temukan referensi belajar dalam satu platform.</p>
            </div>
        </div>

    </div>
</section>


<!-- FAKULTAS -->
<section class="section faculty-section" id="fakultas">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-label">JELAJAHI BERDASARKAN</span>
                <h2>Temukan Materi <span>Fakultasmu</span></h2>
                <p>Pilih fakultas untuk menemukan materi perkuliahan yang relevan.</p>
            </div>

            <a href="user/jelajahi.php" class="text-link">Lihat semua materi →</a>
        </div>

        <div class="faculty-grid">

            <a href="user/jelajahi.php?fakultas=Fakultas%20Teknik" class="faculty-card">
                <div class="faculty-icon icon-blue">⚙</div>
                <h3>Fakultas Teknik</h3>
                <p>Teknik Informatika dan bidang teknik lainnya</p>
                <span class="faculty-arrow">↗</span>
            </a>

            <a href="user/jelajahi.php?fakultas=Fakultas%20Ekonomi%20dan%20Bisnis" class="faculty-card">
                <div class="faculty-icon icon-orange">▤</div>
                <h3>Ekonomi dan Bisnis</h3>
                <p>Materi ekonomi, bisnis, dan manajemen</p>
                <span class="faculty-arrow">↗</span>
            </a>

            <a href="user/jelajahi.php?fakultas=Fakultas%20Hukum" class="faculty-card">
                <div class="faculty-icon icon-purple">⚖</div>
                <h3>Fakultas Hukum</h3>
                <p>Referensi dan catatan bidang hukum</p>
                <span class="faculty-arrow">↗</span>
            </a>

            <a href="user/jelajahi.php?fakultas=Fakultas%20Keguruan" class="faculty-card">
                <div class="faculty-icon icon-green">✎</div>
                <h3>Keguruan dan Pendidikan</h3>
                <p>Materi pembelajaran dan pendidikan</p>
                <span class="faculty-arrow">↗</span>
            </a>

        </div>
    </div>
</section>


<!-- MATERI TERBARU -->
<section class="section material-section" id="materi">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-label">REFERENSI PEMBELAJARAN</span>
                <h2>Materi <span>Terbaru</span></h2>
                <p>Temukan berbagai materi yang dibagikan mahasiswa.</p>
            </div>

            <a href="user/jelajahi.php" class="text-link">Jelajahi semua →</a>
        </div>

        <div class="material-grid">

            <?php if ($jumlah_materi > 0): ?>

                <?php while ($materi = mysqli_fetch_assoc($query)): ?>

                    <div class="material-card">

                        <div class="material-cover">
                            <div class="file-icon large">
                                FILE
                            </div>
                            <span class="material-category">
                                <?= htmlspecialchars($materi['kategori']); ?>
                            </span>
                        </div>

                        <div class="material-body">

                            <span class="material-faculty">
                                <?= htmlspecialchars($materi['fakultas']); ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($materi['judul']); ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($materi['mata_kuliah'] ?? 'Materi Perkuliahan'); ?>
                            </p>

                            <div class="material-footer">
                                <span>👤 <?= htmlspecialchars($materi['nama_pengguna']); ?></span>
                                <a href="user/detail-materi.php?id=<?= (int)$materi['id']; ?>">Lihat Detail →</a>
                            </div>

                        </div>
                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-material">
                    <div class="empty-icon">📂</div>
                    <h3>Belum Ada Materi</h3>
                    <p>Materi yang telah disetujui admin akan tampil di bagian ini.</p>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>


<!-- CTA -->
<section class="cta-section" id="tentang">
    <div class="container cta-content">

        <div>
            <span class="cta-label">MULAI BERKONTRIBUSI</span>
            <h2>Punya Catatan Bermanfaat?<br>Bagikan Bersama Mahasiswa Lain.</h2>
            <p>Jadikan catatanmu lebih berarti dengan berbagi pengetahuan.</p>
        </div>

        <a href="register.php" class="btn-cta">Gabung ClassNote →</a>

    </div>
</section>


<!-- FOOTER -->
<footer class="footer">
    <div class="container footer-content">

        <a href="index.php" class="logo footer-logo">
            <div class="logo-icon">C</div>
            <span>Class<span class="logo-blue">Note.</span></span>
        </a>

        <p>Platform berbagi catatan dan materi perkuliahan mahasiswa Universitas Pamulang.</p>

        <span class="copyright">
            © <?= date('Y'); ?> ClassNote. All rights reserved.
        </span>

    </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
