<?php
require_once '../config/init.php';
require_once '../functions.php';

// Cek otentikasi sebagai admin
check_admin();

$id_user = $_SESSION['user_id'];
$notification = null;

// Proses update profil
if (isset($_POST['update_profil'])) {
    $result = update_profile($id_user, $_POST);
    $notification = ['type' => $result['status'], 'message' => $result['message']];
}

// Proses update password
if (isset($_POST['update_password'])) {
    $result = update_password($id_user, $_POST);
    $notification = ['type' => $result['status'], 'message' => $result['message']];
}

// Proses upload foto
if (isset($_POST['upload_foto']) && isset($_FILES['foto_profil'])) {
    $result = update_profile_picture($id_user, $_FILES['foto_profil']);
    $notification = ['type' => $result['status'], 'message' => $result['message']];
}
?>
<?php require_once '../templates/header_admin.php'; // 1. Memulai HTML dan membuka <div id="wrapper"> ?>
<title>Profil Admin - Sanekala FC</title>
<?php require_once '../templates/sidebar_admin.php'; // 2. Memuat sidebar dan navbar atas, lalu membuka <div id="page-content-wrapper"> ?>

<!-- 3. Konten utama halaman dimulai di sini -->
<div class="container-fluid px-4 py-4">
    <h1 class="mt-4">Profil Saya</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Profil Saya</li>
    </ol>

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
                    <h5>Informasi Akun Admin</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="../assets/img/profile/<?php echo htmlspecialchars($_SESSION['user_foto']); ?>" class="img-thumbnail rounded-circle mb-3" alt="Foto Profil" style="width: 150px; height: 150px; object-fit: cover;">
                            <form action="profil.php" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <input class="form-control form-control-sm" type="file" name="foto_profil" id="foto_profil" required>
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
                                <button type="submit" name="update_profil" class="btn btn-primary">Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ubah Password -->
        <div class="col-lg-4">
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
        </div>
    </div>
</div>
<!-- Konten utama berakhir di sini -->

</div> <!-- 4. Menutup #page-content-wrapper dari sidebar_admin.php -->
</div> <!-- 5. Menutup #wrapper dari header_admin.php -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Sidebar toggle script
    window.addEventListener('DOMContentLoaded', event => {
        const sidebarToggle = document.body.querySelector('#sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', event => {
                event.preventDefault();
                document.body.querySelector('#wrapper').classList.toggle('sidebar-toggled');
            });
        }
    });
</script>
</body>
</html>
