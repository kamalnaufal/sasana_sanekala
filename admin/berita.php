<?php
require_once '../config/init.php';
require_once '../functions.php';

check_admin();

$notification = null;
$edit_data = null;

// Proses form (Tambah/Update)
if (isset($_POST['save_news'])) {
    $id = $_POST['id_berita'];
    $file = isset($_FILES['gambar']) ? $_FILES['gambar'] : null;
    if (empty($id)) {
        $result = add_news($_POST, $file);
    } else {
        $result = update_news($id, $_POST, $file);
    }
    $notification = ['type' => $result['status'], 'message' => $result['message']];
}

// Proses Hapus
if (isset($_POST['delete_news'])) {
    if (delete_news($_POST['id_berita'])) {
        $notification = ['type' => 'success', 'message' => 'Berita berhasil dihapus.'];
    } else {
        $notification = ['type' => 'danger', 'message' => 'Gagal menghapus berita.'];
    }
}

// Ambil data untuk form edit
if (isset($_GET['edit'])) {
    $edit_data = get_news_by_id($_GET['edit']);
}

$all_news = get_all_news();
?>
<?php require_once '../templates/header_admin.php'; // 1. Memulai HTML dan membuka <div id="wrapper"> ?>
<title>Kelola Berita - Admin</title>
<?php require_once '../templates/sidebar_admin.php'; // 2. Memuat sidebar dan navbar atas, lalu membuka <div id="page-content-wrapper"> ?>

<!-- 3. Konten utama halaman dimulai di sini -->
<div class="container-fluid px-4 py-4">
    <h1 class="mt-4">Kelola Berita</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Berita</li>
    </ol>

    <?php if ($notification): ?>
        <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $notification['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-newspaper me-1"></i>Daftar Berita & Informasi</span>
            <a href="berita.php?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tulis Berita Baru</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tanggal Publikasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_news as $news): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($news['judul']); ?></td>
                            <td><?php echo htmlspecialchars($news['nama_admin']); ?></td>
                            <td><?php echo date('d M Y, H:i', strtotime($news['created_at'])); ?></td>
                            <td>
                                <a href="berita.php?edit=<?php echo $news['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?php echo $news['id']; ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['action']) || isset($_GET['edit'])): ?>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            <?php echo $edit_data ? 'Edit Berita' : 'Tulis Berita Baru'; ?>
        </div>
        <div class="card-body">
            <form action="berita.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_berita" value="<?php echo $edit_data['id'] ?? ''; ?>">
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Berita</label>
                    <input type="text" class="form-control" name="judul" value="<?php echo htmlspecialchars($edit_data['judul'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="konten" class="form-label">Isi Konten</label>
                    <textarea class="form-control" name="konten" rows="10" required><?php echo htmlspecialchars($edit_data['konten'] ?? ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar Utama</label>
                    <input class="form-control" type="file" name="gambar" <?php echo !$edit_data ? 'required' : ''; ?>>
                    <?php if ($edit_data && $edit_data['gambar']): ?>
                        <small class="form-text text-muted">Gambar saat ini: <?php echo $edit_data['gambar']; ?>. Kosongkan jika tidak ingin mengubah.</small>
                        <input type="hidden" name="gambar_lama" value="<?php echo $edit_data['gambar']; ?>">
                    <?php endif; ?>
                </div>
                <button type="submit" name="save_news" class="btn btn-primary">Publikasikan</button>
                <a href="berita.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
    <?php endif; ?>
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
                Yakin ingin menghapus berita ini secara permanen?
            </div>
            <div class="modal-footer">
                <form action="berita.php" method="POST">
                    <input type="hidden" name="id_berita" id="delete_id_berita">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="delete_news" class="btn btn-danger">Ya, Hapus</button>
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
        deleteModal.querySelector('#delete_id_berita').value = id;
    });
</script>
</body>
</html>
