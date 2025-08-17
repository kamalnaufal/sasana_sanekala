<?php
require_once '../config/init.php';
require_once '../functions.php';

check_login();

$notification = null;

// Proses reservasi jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reservasi'])) {
    $id_jadwal = $_POST['id_jadwal'];
    $tanggal_reservasi = $_POST['tanggal_reservasi'];
    $id_user = $_SESSION['user_id'];

    $result = create_reservasi($id_user, $id_jadwal, $tanggal_reservasi);
    $notification = [
        'type' => $result['status'] == 'success' ? 'success' : 'danger',
        'message' => $result['message']
    ];
}

// Ambil data jadwal
$jadwal_grouped = get_jadwal_grouped();
$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal & Reservasi - Sanekala Fighting Camp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        .table-dark-custom {
            --bs-table-bg: #212529;
            --bs-table-border-color: #373b3e;
            --bs-table-striped-bg: #2c3034;
            --bs-table-hover-bg: #323539;
        }
        .day-header {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            color: #ffc107;
        }
    </style>
</head>
<body>
    
    <!-- Navbar (sama seperti di dashboard.php) -->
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
                        <a class="nav-link active" href="jadwal.php">Jadwal & Reservasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="histori.php">Histori Reservasi</a>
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
        <h1 class="mb-4" style="font-family: 'Bebas Neue', sans-serif; color: #ffc107;">Jadwal Latihan Mingguan</h1>
        
        <?php if ($notification): ?>
            <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $notification['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php foreach ($days as $day): ?>
            <div class="col-lg-6 mb-4">
                <div class="card bg-dark-subtle">
                    <div class="card-header day-header"><?php echo $day; ?></div>
                    <div class="card-body">
                        <?php if (!empty($jadwal_grouped[$day])): ?>
                            <ul class="list-group list-group-flush">
                            <?php foreach ($jadwal_grouped[$day] as $jadwal): ?>
                                <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo htmlspecialchars($jadwal['nama_latihan']); ?></strong><br>
                                        <small class="text-muted">
                                            <i class="far fa-clock"></i> <?php echo date('H:i', strtotime($jadwal['jam_mulai'])); ?> - <?php echo date('H:i', strtotime($jadwal['jam_selesai'])); ?> | 
                                            <i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($jadwal['instruktur']); ?>
                                        </small>
                                    </div>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#reservasiModal" data-id-jadwal="<?php echo $jadwal['id']; ?>" data-nama-latihan="<?php echo htmlspecialchars($jadwal['nama_latihan']); ?>">
                                        Reservasi
                                    </button>
                                </li>
                            <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-center text-muted">Tidak ada jadwal latihan.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal Reservasi -->
    <div class="modal fade" id="reservasiModal" tabindex="-1" aria-labelledby="reservasiModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reservasiModalLabel">Konfirmasi Reservasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="jadwal.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_jadwal" id="modal_id_jadwal">
                        <p>Anda akan melakukan reservasi untuk kelas: <strong id="modal_nama_latihan"></strong></p>
                        <div class="mb-3">
                            <label for="tanggal_reservasi" class="form-label">Pilih Tanggal:</label>
                            <input type="date" class="form-control" id="tanggal_reservasi" name="tanggal_reservasi" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="reservasi" class="btn btn-warning">Konfirmasi Reservasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script untuk mengisi data ke modal saat tombol reservasi diklik
        const reservasiModal = document.getElementById('reservasiModal');
        reservasiModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const idJadwal = button.getAttribute('data-id-jadwal');
            const namaLatihan = button.getAttribute('data-nama-latihan');

            const modalTitle = reservasiModal.querySelector('.modal-title');
            const modalBodyIdJadwal = reservasiModal.querySelector('#modal_id_jadwal');
            const modalBodyNamaLatihan = reservasiModal.querySelector('#modal_nama_latihan');
            const modalTanggalInput = reservasiModal.querySelector('#tanggal_reservasi');

            modalBodyIdJadwal.value = idJadwal;
            modalBodyNamaLatihan.textContent = namaLatihan;

            // Set tanggal minimum ke hari ini
            const today = new Date().toISOString().split('T')[0];
            modalTanggalInput.setAttribute('min', today);
            modalTanggalInput.value = today; // Default ke hari ini
        });
    </script>
</body>
</html>
