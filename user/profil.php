<?php
require_once '../config/init.php';
require_once '../functions.php';

check_login();
$id_user = $_SESSION['user_id'];
$notification = null;

// Proses update profil
if (isset($_POST['update_profil'])) {
    $result = update_profile($id_user, $_POST);
    $notification = ['type' => $result['status'] == 'success' ? 'success' : 'danger', 'message' => $result['message']];
}

// Proses update password
if (isset($_POST['update_password'])) {
    $result = update_password($id_user, $_POST);
    $notification = ['type' => $result['status'] == 'success' ? 'success' : 'danger', 'message' => $result['message']];
}

// Proses upload foto
if (isset($_POST['upload_foto']) && isset($_FILES['foto_profil'])) {
    // Logika upload foto akan ditambahkan di sini.
    // Untuk saat ini, kita beri notifikasi placeholder.
    $notification = ['type' => 'info', 'message' => 'Fitur upload foto akan segera tersedia.'];
}

// Proses hapus akun
if (isset($_POST['hapus_akun'])) {
    if (delete_account($id_user)) {
        // Logout setelah akun dihapus
        header("Location: ../logout.php");
        exit;
    } else {
        $notification = ['type' => 'danger', 'message' => 'Gagal menghapus akun.'];
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale-1.0">
    <title>Profil Saya - Sanekala Fighting Camp</title>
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
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="jadwal.php">Jadwal & Reservasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="histori.php">Histori Reservasi</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['user_nama']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item active" href="profil.php">Profil Saya</a></li>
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
        <h1 class="mb-4" style="font-family: 'Bebas Neue', sans-serif; color: #ffc107;">Pengaturan Profil</h1>
        
        <?php if ($notification): ?>
            <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $notification['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Kolom Kiri: Foto & Update Info -->
            <div class="col-lg-8">
                <div class="card bg-dark-subtle mb-4">
                    <div class="card-header">
                        <h5>Informasi Akun</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <img src="../assets/img/profile/<?php echo htmlspecialchars($_SESSION['user_foto']); ?>" class="img-thumbnail rounded-circle mb-3" alt="Foto Profil" style="width: 150px; height: 150px; object-fit: cover;">
                                <form action="profil.php" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <input class="form-control form-control-sm" type="file" name="foto_profil" id="foto_profil">
                                    </div>
                                    <button type="submit" name="upload_foto" class="btn btn-sm btn-outline-warning">Upload Foto Baru</button>
                                </form>
                            </div>
                            <div class="col-md-8">
                                <form action="profil.php" method="POST">
                                    <div class="mb-3">
                                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($_SESSION['user_nama']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Alamat Email</label>
                                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" required>
                                    </div>
                                    <button type="submit" name="update_profil" class="btn btn-warning">Simpan Perubahan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Ubah Password & Hapus Akun -->
            <div class="col-lg-4">
                <!-- Ubah Password -->
                <div class="card bg-dark-subtle mb-4">
                    <div class="card-header">
                        <h5>Ubah Password</h5>
                    </div>
                    <div class="card-body">
                        <form action="profil.php" method="POST">
                            <div class="mb-3">
                                <label for="password_lama" class="form-label">Password Lama</label>
                                <input type="password" class="form-control" id="password_lama" name="password_lama" required>
                            </div>
                            <div class="mb-3">
                                <label for="password_baru" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="password_baru" name="password_baru" required>
                            </div>
                            <div class="mb-3">
                                <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required>
                            </div>
                            <button type="submit" name="update_password" class="btn btn-secondary w-100">Ubah Password</button>
                        </form>
                    </div>
                </div>

                <!-- Hapus Akun -->
                <div class="card border-danger bg-dark-subtle">
                    <div class="card-header border-danger text-danger">
                        <h5>Zona Berbahaya</h5>
                    </div>
                    <div class="card-body text-center">
                        <p class="text-danger-emphasis">Tindakan ini tidak dapat diurungkan. Semua data reservasi Anda akan hilang.</p>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapusAkunModal">
                            Hapus Akun Saya
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Akun -->
    <div class="modal fade" id="hapusAkunModal" tabindex="-1" aria-labelledby="hapusAkunModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="hapusAkunModalLabel">Konfirmasi Hapus Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda benar-benar yakin ingin menghapus akun Anda secara permanen?
                </div>
                <div class="modal-footer">
                    <form action="profil.php" method="POST">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="hapus_akun" class="btn btn-danger">Ya, Hapus Akun Saya</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
