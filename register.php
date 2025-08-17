<?php
// Memasukkan file inisialisasi dan fungsi
require_once 'config/init.php';
require_once 'functions.php';

$notification = null; // Variabel untuk menyimpan notifikasi

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Panggil fungsi registrasi
    $result = register_user($_POST);

    // Siapkan notifikasi berdasarkan hasil registrasi
    if ($result['status'] == 'success') {
        $notification = [
            'type' => 'success',
            'message' => $result['message']
        ];
    } else {
        $notification = [
            'type' => 'danger',
            'message' => $result['message']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sanekala Fighting Camp</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px 0;
        }
        .register-container {
            max-width: 450px;
            width: 100%;
        }
        .card {
            background-color: #1e1e1e;
            border: 1px solid #333;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }
        .card-header {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            text-align: center;
            background-color: transparent;
            border-bottom: 1px solid #333;
            color: #ffc107;
        }
        .form-control {
            background-color: #2a2a2a;
            border: 1px solid #444;
            color: #e0e0e0;
        }
        .form-control:focus {
            background-color: #2a2a2a;
            border-color: #ffc107;
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
            color: #e0e0e0;
        }
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000;
            font-weight: bold;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }
        .form-text a {
            color: #ffc107;
            text-decoration: none;
        }
        .form-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="register-container p-3">
        <div class="card">
            <div class="card-header">
                Buat Akun
            </div>
            <div class="card-body p-4">
                <?php if ($notification): ?>
                    <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
                        <?php echo $notification['message']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="konfirmasi_password" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning">Daftar</button>
                    </div>
                </form>
                <div class="mt-3 text-center">
                    <p class="form-text">Sudah punya akun? <a href="login.php">Login di sini</a></p>
                </div>
            </div>
        </div>
        <div class="text-center mt-3">
             <a href="index.php" class="text-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Homepage</a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
