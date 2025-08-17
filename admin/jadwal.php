<?php
require_once '../config/init.php';
require_once '../functions.php';

check_admin();

$notification = null;
$edit_data = null;

// Proses form (Tambah/Update)
if (isset($_POST['save_schedule'])) {
    $id = $_POST['id_jadwal'];
    if (empty($id)) {
        // Tambah baru
        $result = add_schedule($_POST);
    } else {
        // Update
        $result = update_schedule($id, $_POST);
    }
    $notification = ['type' => $result['status'], 'message' => $result['message']];
}

// Proses Hapus
if (isset($_POST['delete_schedule'])) {
    $id = $_POST['id_jadwal'];
    if (delete_schedule($id)) {
        $notification = ['type' => 'success', 'message' => 'Jadwal berhasil dihapus.'];
    } else {
        $notification = ['type' => 'danger', 'message' => 'Gagal menghapus jadwal. Mungkin terkait dengan data reservasi.'];
    }
}

// Ambil data untuk form edit
if (isset($_GET['edit'])) {
    $edit_data = get_schedule_by_id($_GET['edit']);
}

$schedules = get_all_schedules();
?>
<?php require_once '../templates/header_admin.php'; // 1. Memulai HTML dan membuka <div id="wrapper"> ?>
<title>Kelola Jadwal - Admin</title>
<?php require_once '../templates/sidebar_admin.php'; // 2. Memuat sidebar dan navbar atas, lalu membuka <div id="page-content-wrapper"> ?>

<!-- 3. Konten utama halaman dimulai di sini -->
<div class="container-fluid px-4 py-4">
    <h1 class="mt-4">Kelola Jadwal</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Jadwal</li>
    </ol>

    <?php if ($notification): ?>
        <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $notification['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-table me-1"></i>Daftar Jadwal Latihan</span>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                <i class="fas fa-plus"></i> Tambah Jadwal Baru
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Nama Latihan</th>
                            <th>Instruktur</th>
                            <th>Kuota</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedules as $sch): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($sch['hari']); ?></td>
                            <td><?php echo date('H:i', strtotime($sch['jam_mulai'])) . ' - ' . date('H:i', strtotime($sch['jam_selesai'])); ?></td>
                            <td><?php echo htmlspecialchars($sch['nama_latihan']); ?></td>
                            <td><?php echo htmlspecialchars($sch['instruktur']); ?></td>
                            <td><?php echo htmlspecialchars($sch['kuota']); ?></td>
                            <td>
                                <span class="badge text-bg-<?php echo ($sch['status'] == 'Aktif') ? 'success' : 'secondary'; ?>">
                                    <?php echo htmlspecialchars($sch['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="jadwal.php?edit=<?php echo $sch['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?php echo $sch['id']; ?>" title="Hapus"><i class="fas fa-trash"></i></button>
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

<!-- Modal Tambah/Edit Jadwal -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="jadwal.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="scheduleModalLabel"><?php echo $edit_data ? 'Edit Jadwal' : 'Tambah Jadwal Baru'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_jadwal" value="<?php echo $edit_data['id'] ?? ''; ?>">
                    <div class="mb-3">
                        <label for="hari" class="form-label">Hari</label>
                        <select class="form-select" id="hari" name="hari" required>
                            <?php $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']; ?>
                            <?php foreach ($days as $day): ?>
                                <option value="<?php echo $day; ?>" <?php echo (isset($edit_data['hari']) && $edit_data['hari'] == $day) ? 'selected' : ''; ?>><?php echo $day; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jam_mulai" class="form-label">Jam Mulai</label>
                            <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" value="<?php echo $edit_data['jam_mulai'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jam_selesai" class="form-label">Jam Selesai</label>
                            <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" value="<?php echo $edit_data['jam_selesai'] ?? ''; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="nama_latihan" class="form-label">Nama Latihan</label>
                        <input type="text" class="form-control" id="nama_latihan" name="nama_latihan" value="<?php echo htmlspecialchars($edit_data['nama_latihan'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="instruktur" class="form-label">Instruktur</label>
                        <input type="text" class="form-control" id="instruktur" name="instruktur" value="<?php echo htmlspecialchars($edit_data['instruktur'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="kuota" class="form-label">Kuota</label>
                        <input type="number" class="form-control" id="kuota" name="kuota" value="<?php echo $edit_data['kuota'] ?? ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Aktif" <?php echo (isset($edit_data['status']) && $edit_data['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="Tidak Aktif" <?php echo (isset($edit_data['status']) && $edit_data['status'] == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="save_schedule" class="btn btn-primary">Simpan Jadwal</button>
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
                Apakah Anda yakin ingin menghapus jadwal ini?
            </div>
            <div class="modal-footer">
                <form action="jadwal.php" method="POST">
                    <input type="hidden" name="id_jadwal" id="delete_id_jadwal">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="delete_schedule" class="btn btn-danger">Ya, Hapus</button>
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
        var scheduleModal = new bootstrap.Modal(document.getElementById('scheduleModal'));
        scheduleModal.show();
    });
    <?php endif; ?>

    // Script untuk mengirim ID ke modal hapus
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const modalInput = deleteModal.querySelector('#delete_id_jadwal');
        modalInput.value = id;
    });
</script>
</body>
</html>
