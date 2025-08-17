<?php
require_once '../config/init.php';
require_once '../functions.php';

check_admin();

$notification = null;

// Proses form tambah foto
if (isset($_POST['add_photo'])) {
    $result = add_gallery_photo($_POST, $_FILES['path_foto']);
    $notification = ['type' => $result['status'], 'message' => $result['message']];
}

// Proses Hapus
if (isset($_POST['delete_photo'])) {
    if (delete_gallery_photo($_POST['id_foto'])) {
        $notification = ['type' => 'success', 'message' => 'Foto berhasil dihapus.'];
    } else {
        $notification = ['type' => 'danger', 'message' => 'Gagal menghapus foto.'];
    }
}

$photos = get_all_gallery_photos();
?>
<?php require_once '../templates/header_admin.php'; // 1. Memulai HTML dan membuka <div id="wrapper"> ?>
<title>Kelola Galeri - Admin</title>
<?php require_once '../templates/sidebar_admin.php'; // 2. Memuat sidebar dan navbar atas, lalu membuka <div id="page-content-wrapper"> ?>

<!-- 3. Konten utama halaman dimulai di sini -->
<div class="container-fluid px-4 py-4">
    <h1 class="mt-4">Kelola Galeri</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Galeri</li>
    </ol>

    <?php if ($notification): ?>
        <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $notification['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Form Upload -->
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-upload me-1"></i>Upload Foto Baru</div>
        <div class="card-body">
            <form action="galeri.php" method="POST" enctype="multipart/form-data">
                <div class="row align-items-end">
                    <div class="col-md-5 mb-3">
                        <label for="judul_foto" class="form-label">Judul Foto</label>
                        <input type="text" class="form-control" name="judul_foto" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label for="path_foto" class="form-label">Pilih File Gambar</label>
                        <input class="form-control" type="file" name="path_foto" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <button type="submit" name="add_photo" class="btn btn-primary w-100">Upload</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Foto -->
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-images me-1"></i>Daftar Foto di Galeri</div>
        <div class="card-body">
            <div class="row">
                <?php if (!empty($photos)): ?>
                    <?php foreach ($photos as $photo): ?>
                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                        <div class="card h-100">
                            <img src="../assets/img/gallery/<?php echo htmlspecialchars($photo['path_foto']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($photo['judul_foto']); ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <p class="card-text"><?php echo htmlspecialchars($photo['judul_foto']); ?></p>
                            </div>
                            <div class="card-footer text-center">
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?php echo $photo['id']; ?>">Hapus</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted">Belum ada foto di galeri.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<!-- Konten utama berakhir di sini -->

<!-- Modal Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus foto ini?
            </div>
            <div class="modal-footer">
                <form action="galeri.php" method="POST">
                    <input type="hidden" name="id_foto" id="delete_id_foto">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="delete_photo" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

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

    // Script untuk mengirim ID ke modal hapus
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        deleteModal.querySelector('#delete_id_foto').value = id;
    });
</script>
</body>
</html>
