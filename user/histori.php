<?php
require_once '../config/init.php';
require_once '../functions.php';

check_login();

// Ambil data histori reservasi untuk user yang sedang login
$reservations = get_user_reservations($_SESSION['user_id']);

// Fungsi kecil untuk menentukan warna badge berdasarkan status
function get_status_badge($status) {
    switch ($status) {
        case 'Dikonfirmasi':
            return 'success';
        case 'Ditolak':
            return 'danger';
        case 'Selesai':
            return 'secondary';
        case 'Menunggu Konfirmasi':
        default:
            return 'warning';
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Reservasi - Sanekala Fighting Camp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">
</head>
<body>
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php" style="font-family: 'Bebas Neue', sans-serif; font-size: 2rem;">SANEKALA FC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="userNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="jadwal.php">Jadwal & Reservasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="histori.php">Histori Reservasi</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['user_nama']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profil.php">Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <h1 class="mb-4" style="font-family: 'Bebas Neue', sans-serif; color: #ffc107;">Histori Reservasi Anda</h1>
        
        <div class="card bg-dark-subtle">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Latihan</th>
                                <th>Tanggal</th>
                                <th>Jadwal</th>
                                <th>Instruktur</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($reservations)): ?>
                                <?php foreach ($reservations as $res): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($res['nama_latihan']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($res['tanggal_reservasi'])); ?></td>
                                        <td><?php echo htmlspecialchars($res['hari']) . ', ' . date('H:i', strtotime($res['jam_mulai'])); ?></td>
                                        <td><?php echo htmlspecialchars($res['instruktur']); ?></td>
                                        <td>
                                            <span class="badge text-bg-<?php echo get_status_badge($res['status_reservasi']); ?>">
                                                <?php echo htmlspecialchars($res['status_reservasi']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Anda belum memiliki riwayat reservasi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
