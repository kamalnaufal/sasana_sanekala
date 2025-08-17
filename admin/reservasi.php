<?php
require_once '../config/init.php';
require_once '../functions.php';

check_admin();

$notification = null;

// Proses update status jika ada request POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $id_reservasi = $_POST['id_reservasi'];
    $status_baru = $_POST['status_baru'];

    if (update_reservation_status($id_reservasi, $status_baru)) {
        $notification = ['type' => 'success', 'message' => 'Status reservasi berhasil diperbarui.'];
    } else {
        $notification = ['type' => 'danger', 'message' => 'Gagal memperbarui status.'];
    }
}

// Ambil semua data reservasi
$reservations = get_all_reservations();

// Fungsi kecil untuk menentukan warna badge berdasarkan status
function get_status_badge($status) {
    switch ($status) {
        case 'Dikonfirmasi': return 'success';
        case 'Ditolak': return 'danger';
        case 'Selesai': return 'secondary';
        case 'Menunggu Konfirmasi': default: return 'warning';
    }
}
?>
<?php require_once '../templates/header_admin.php'; // 1. Memulai HTML dan membuka <div id="wrapper"> ?>
<title>Kelola Reservasi - Admin</title>
<?php require_once '../templates/sidebar_admin.php'; // 2. Memuat sidebar dan navbar atas, lalu membuka <div id="page-content-wrapper"> ?>

<!-- 3. Konten utama halaman dimulai di sini -->
<div class="container-fluid px-4 py-4">
    <h1 class="mt-4">Kelola Reservasi</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Reservasi</li>
    </ol>

    <?php if ($notification): ?>
        <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $notification['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Daftar Semua Reservasi
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Pengguna</th>
                            <th>Nama Latihan</th>
                            <th>Tanggal Latihan</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($reservations)): ?>
                            <?php foreach ($reservations as $res): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($res['nama_user']); ?></td>
                                    <td><?php echo htmlspecialchars($res['nama_latihan']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($res['tanggal_reservasi'])); ?></td>
                                    <td><?php echo htmlspecialchars($res['hari']) . ', ' . date('H:i', strtotime($res['jam_mulai'])); ?></td>
                                    <td>
                                        <span class="badge text-bg-<?php echo get_status_badge($res['status_reservasi']); ?>">
                                            <?php echo htmlspecialchars($res['status_reservasi']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($res['status_reservasi'] == 'Menunggu Konfirmasi'): ?>
                                            <form action="reservasi.php" method="POST" class="d-inline">
                                                <input type="hidden" name="id_reservasi" value="<?php echo $res['id']; ?>">
                                                <input type="hidden" name="status_baru" value="Dikonfirmasi">
                                                <button type="submit" name="update_status" class="btn btn-success btn-sm" title="Konfirmasi"><i class="fas fa-check"></i></button>
                                            </form>
                                            <form action="reservasi.php" method="POST" class="d-inline">
                                                <input type="hidden" name="id_reservasi" value="<?php echo $res['id']; ?>">
                                                <input type="hidden" name="status_baru" value="Ditolak">
                                                <button type="submit" name="update_status" class="btn btn-danger btn-sm" title="Tolak"><i class="fas fa-times"></i></button>
                                            </form>
                                        <?php elseif ($res['status_reservasi'] == 'Dikonfirmasi'): ?>
                                             <form action="reservasi.php" method="POST" class="d-inline">
                                                <input type="hidden" name="id_reservasi" value="<?php echo $res['id']; ?>">
                                                <input type="hidden" name="status_baru" value="Selesai">
                                                <button type="submit" name="update_status" class="btn btn-secondary btn-sm" title="Tandai Selesai"><i class="fas fa-flag-checkered"></i></button>
                                            </form>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data reservasi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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
