<?php
require_once '../config/init.php';
require_once '../functions.php';

check_admin();

$notification = null;

// Proses form tambah transaksi
if (isset($_POST['add_transaction'])) {
    $result = add_transaction($_POST);
    $notification = ['type' => $result['status'], 'message' => $result['message']];
}

// Proses Hapus
if (isset($_POST['delete_transaction'])) {
    if (delete_transaction($_POST['id_transaksi'])) {
        $notification = ['type' => 'success', 'message' => 'Transaksi berhasil dihapus.'];
    } else {
        $notification = ['type' => 'danger', 'message' => 'Gagal menghapus transaksi.'];
    }
}

$transactions = get_all_transactions();
$summary = get_financial_summary();
?>
<?php require_once '../templates/header_admin.php'; // 1. Memulai HTML dan membuka <div id="wrapper"> ?>
<title>Kelola Keuangan - Admin</title>
<?php require_once '../templates/sidebar_admin.php'; // 2. Memuat sidebar dan navbar atas, lalu membuka <div id="page-content-wrapper"> ?>

<!-- 3. Konten utama halaman dimulai di sini -->
<div class="container-fluid px-4 py-4">
    <h1 class="mt-4">Kelola Keuangan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Keuangan</li>
    </ol>

    <?php if ($notification): ?>
        <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $notification['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Ringkasan Keuangan -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="fs-5">Total Pemasukan</div>
                    <div class="fs-3 fw-bold">Rp <?php echo number_format($summary['pemasukan'], 2, ',', '.'); ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">
                    <div class="fs-5">Total Pengeluaran</div>
                    <div class="fs-3 fw-bold">Rp <?php echo number_format($summary['pengeluaran'], 2, ',', '.'); ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-12 mb-4">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="fs-5">Saldo Akhir</div>
                    <div class="fs-3 fw-bold">Rp <?php echo number_format($summary['saldo'], 2, ',', '.'); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Tambah Transaksi -->
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-plus-circle me-1"></i>Catat Transaksi Baru</div>
        <div class="card-body">
            <form action="keuangan.php" method="POST">
                <div class="row align-items-end">
                    <div class="col-md-2 mb-3">
                        <label for="jenis" class="form-label">Jenis</label>
                        <select class="form-select" name="jenis" required>
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <input type="text" class="form-control" name="deskripsi" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="jumlah" class="form-label">Jumlah (Rp)</label>
                        <input type="number" step="0.01" class="form-control" name="jumlah" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label for="tanggal_transaksi" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal_transaksi" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-1 mb-3">
                        <button type="submit" name="add_transaction" class="btn btn-primary w-100">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi -->
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-history me-1"></i>Riwayat Transaksi</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $trans): ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($trans['tanggal_transaksi'])); ?></td>
                            <td><?php echo htmlspecialchars($trans['deskripsi']); ?></td>
                            <td>
                                <span class="badge text-bg-<?php echo ($trans['jenis'] == 'Pemasukan') ? 'success' : 'danger'; ?>">
                                    <?php echo $trans['jenis']; ?>
                                </span>
                            </td>
                            <td>Rp <?php echo number_format($trans['jumlah'], 2, ',', '.'); ?></td>
                            <td>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?php echo $trans['id']; ?>"><i class="fas fa-trash"></i></button>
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

<!-- Modal Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus transaksi ini?
            </div>
            <div class="modal-footer">
                <form action="keuangan.php" method="POST">
                    <input type="hidden" name="id_transaksi" id="delete_id_transaksi">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="delete_transaction" class="btn btn-danger">Ya, Hapus</button>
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
        deleteModal.querySelector('#delete_id_transaksi').value = id;
    });
</script>
</body>
</html>
