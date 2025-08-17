<?php
require_once '../config/init.php';
require_once '../functions.php';

check_admin();

$notification = null;
$edit_data = null;

// Proses form (Tambah/Update)
if (isset($_POST['save_user'])) {
    $id = $_POST['id_user'];
    if (empty($id)) {
        $result = add_user_by_admin($_POST);
    } else {
        $result = update_user_by_admin($id, $_POST);
    }
    $notification = ['type' => $result['status'], 'message' => $result['message']];
}

// Proses Hapus
if (isset($_POST['delete_user'])) {
    $id = $_POST['id_user'];
    if (delete_user($id)) {
        $notification = ['type' => 'success', 'message' => 'Pengguna berhasil dihapus.'];
    } else {
        $notification = ['type' => 'danger', 'message' => 'Gagal menghapus pengguna.'];
    }
}

// Ambil data untuk form edit
if (isset($_GET['edit'])) {
    $edit_data = get_user_by_id($_GET['edit']);
}

$users = get_all_users();
?>
<?php require_once '../templates/header_admin.php'; // 1. Memulai HTML dan membuka <div id="wrapper"> ?>
<title>Kelola Pengguna - Admin</title>
<?php require_once '../templates/sidebar_admin.php'; // 2. Memuat sidebar dan navbar atas, lalu membuka <div id="page-content-wrapper"> ?>

<!-- 3. Konten utama halaman dimulai di sini -->
<div class="container-fluid px-4 py-4">
    <h1 class="mt-4">Kelola Pengguna</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Pengguna</li>
    </ol>

    <?php if ($notification): ?>
        <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $notification['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-users me-1"></i>Daftar Pengguna</span>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#userModal">
                <i class="fas fa-plus"></i> Tambah Pengguna Baru
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tanggal Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($user['role']); ?></span></td>
                            <td><?php echo date('d M Y, H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="pengguna.php?edit=<?php echo $user['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?php echo $user['id']; ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Konten utama berakhir di sini -->

<!-- Modal Tambah/Edit Pengguna -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="pengguna.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel"><?php echo $edit_data ? 'Edit Pengguna' : 'Tambah Pengguna Baru'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_user" value="<?php echo $edit_data['id'] ?? ''; ?>">
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap" value="<?php echo htmlspecialchars($edit_data['nama_lengkap'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($edit_data['email'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" <?php echo !$edit_data ? 'required' : ''; ?>>
                        <?php if ($edit_data): ?>
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                        <?php endif; ?>
                    </div>
                     <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" name="role" required>
                            <option value="customer" <?php echo (isset($edit_data['role']) && $edit_data['role'] == 'customer') ? 'selected' : ''; ?>>Customer</option>
                            <option value="admin" <?php echo (isset($edit_data['role']) && $edit_data['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="save_user" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus pengguna ini? Semua data terkait (seperti reservasi) akan ikut terhapus.
            </div>
            <div class="modal-footer">
                <form action="pengguna.php" method="POST">
                    <input type="hidden" name="id_user" id="delete_id_user">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="delete_user" class="btn btn-danger">Ya, Hapus</button>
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

    // Script untuk membuka modal edit jika ada parameter 'edit' di URL
    <?php if (isset($_GET['edit'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        var userModal = new bootstrap.Modal(document.getElementById('userModal'));
        userModal.show();
    });
    <?php endif; ?>

    // Script untuk mengirim ID ke modal hapus
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        deleteModal.querySelector('#delete_id_user').value = id;
    });
</script>
</body>
</html>
