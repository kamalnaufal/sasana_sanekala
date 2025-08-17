<?php
// Memasukkan file inisialisasi dan fungsi
require_once 'config/init.php';
require_once 'functions.php';

// Mengambil data dinamis untuk homepage
$latest_news = get_latest_news(3); // Ambil 3 berita terbaru
$gallery_photos = get_gallery_photos(8); // Ambil 8 foto terbaru
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanekala Fighting Camp - Homepage</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <!-- CSS Kustom -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #121212;
            color: #e0e0e0;
        }
        .navbar {
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
        }
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1591117207239-788bf8de6c3b?q=80&w=873&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center;
            background-size: cover;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        .hero-section h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.8);
        }
        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem;
            text-align: center;
            margin-bottom: 40px;
            color: #ffc107;
        }
        .card {
            background-color: #1e1e1e;
            border: 1px solid #333;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(255, 193, 7, 0.2);
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .price-card.popular {
            border: 2px solid #ffc107;
            transform: scale(1.05);
        }
        .price-card .card-header {
            font-family: 'Bebas Neue', sans-serif;
        }
        .footer {
            background-color: #000;
            color: #777;
        }
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000;
            font-weight: bold;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php" style="font-family: 'Bebas Neue', sans-serif; font-size: 2rem;">SANEKALA FC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#berita">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricelist">Price List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#galeri">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning ms-lg-2" href="register.php">Daftar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <h1>TEMPA DIRI, RAIH PRESTASI</h1>
            <p class="lead">Bergabunglah dengan Sanekala Fighting Camp untuk menjadi versi terbaik dari dirimu.</p>
            <a href="register.php" class="btn btn-warning btn-lg mt-3">Gabung Sekarang</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container my-5">
        <!-- Berita Section -->
        <section id="berita" class="my-5">
            <h2 class="section-title">Berita & Informasi</h2>
            <div class="row">
                <?php if (!empty($latest_news)): ?>
                    <?php foreach ($latest_news as $news): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <img src="assets/uploads/<?php echo htmlspecialchars($news['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($news['judul']); ?>">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?php echo htmlspecialchars($news['judul']); ?></h5>
                                    <p class="card-text flex-grow-1"><?php echo htmlspecialchars($news['konten']); ?></p>
                                    <a href="#" class="btn btn-outline-warning mt-auto">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted">Belum ada berita yang dipublikasikan.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Price List Section -->
        <section id="pricelist" class="my-5">
            <h2 class="section-title">Price List</h2>
            <div class="row justify-content-center">
                <!-- Paket Pemula -->
                <div class="col-lg-4 mb-4">
                    <div class="card price-card text-center">
                        <div class="card-header fs-4">Kids - Student - Reguler</div>
                        <div class="card-body">
                            <h5 class="card-title display-4 fw-bold"><span class="fs-5 d-block text-muted">Start From</span>Rp 15K<small class="text-muted fw-light">/sesi</small></h5>
                            <ul class="list-unstyled mt-3 mb-4">
                                <li>Akses 1x sesi</li>
                                <li>Pendamping Profesional</li>
                                <li>Kelas grup</li>
                            </ul>
                            <a href="https://images.unsplash.com/photo-1755403102697-677542c40b82?q=80&w=411&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="w-100 btn btn-lg btn-outline-warning">Pilih Paket</a>
                        </div>
                    </div>
                </div>
                <!-- Paket Reguler (Populer) -->
                <div class="col-lg-4 mb-4">
                    <div class="card price-card popular text-center">
                        <div class="card-header fs-4 bg-warning text-dark">Unlimited (Populer)</div>
                        <div class="card-body">
                           <h5 class="card-title display-4 fw-bold"><span class="fs-5 d-block text-muted">Start From</span>Rp 300K<small class="text-muted fw-light">/bln</small></h5>
                            <ul class="list-unstyled mt-3 mb-4">
                                <li>Akses tak terbatas/bulan</li>
                                <li>Semua fitur Reguler</li>
                                <li>Kelas grup </li>
                            </ul>
                            <a href="https://images.unsplash.com/photo-1755403102697-677542c40b82?q=80&w=411&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="w-100 btn btn-lg btn-warning">Pilih Paket</a>
                        </div>
                    </div>
                </div>
                <!-- Paket Pro -->
                <div class="col-lg-4 mb-4">
                    <div class="card price-card text-center">
                        <div class="card-header fs-4">Privat</div>
                        <div class="card-body">
                            <h5 class="card-title display-4 fw-bold"><span class="fs-5 d-block text-muted">Start From</span>Rp 50K<small class="text-muted fw-light">/sesi</small></h5>
                            <ul class="list-unstyled mt-3 mb-4">
                                <li>Akses tak terbatas</li>
                                <li>Semua fitur Reguler</li>
                                <li>Program latihan personal</li>
                            </ul>
                            <a href="https://images.unsplash.com/photo-1755403102697-677542c40b82?q=80&w=411&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="w-100 btn btn-lg btn-outline-warning">Pilih Paket</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Galeri Section -->
        <section id="galeri" class="my-5">
            <h2 class="section-title">Galeri Kegiatan</h2>
            <div class="row">
                <?php if (!empty($gallery_photos)): ?>
                    <?php foreach ($gallery_photos as $photo): ?>
                        <div class="col-lg-3 col-md-4 col-6 mb-4">
                            <img src="assets/img/gallery/<?php echo htmlspecialchars($photo['path_foto']); ?>" class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($photo['judul_foto']); ?>" style="width: 100%; height: 250px; object-fit: cover;">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted">Belum ada foto di galeri.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto py-3">
        <div class="container text-center">
            <p>&copy; <?php echo date('Y'); ?> Sanekala Fighting Camp. All Rights Reserved.</p>
            <div>
                <a href="#" class="text-warning me-3"><i class="fab fa-instagram fa-lg"></i></a>
                <a href="#" class="text-warning me-3"><i class="fab fa-facebook fa-lg"></i></a>
                <a href="#" class="text-warning"><i class="fab fa-youtube fa-lg"></i></a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
