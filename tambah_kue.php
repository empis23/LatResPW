<?php
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    if (empty($nama) || empty($harga) || empty($stok)) {
        $error = 'Semua field harus diisi!';
    } elseif (!is_numeric($harga) || $harga <= 0) {
        $error = 'Harga harus berupa angka positif!';
    } elseif (!is_numeric($stok) || $stok < 0) {
        $error = 'Stok harus berupa angka!';
    } elseif (!isset($_FILES['foto']) || $_FILES['foto']['error'] == UPLOAD_ERR_NO_FILE) {
        $error = 'Foto harus diupload!';
    } else {
        $foto = $_FILES['foto'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($foto['type'], $allowed_types)) {
            $error = 'Format foto harus JPG, PNG, atau GIF!';
        } elseif ($foto['size'] > $max_size) {
            $error = 'Ukuran foto maksimal 5MB!';
        } else {
            $extension = pathinfo($foto['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '_' . time() . '.' . $extension;
            $upload_path = 'uploads/' . $filename;
            
            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            if (move_uploaded_file($foto['tmp_name'], $upload_path)) {
                // Insert ke database
                $stmt = mysqli_prepare($connection, "INSERT INTO kue (nama, harga, stok, foto) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "siis", $nama, $harga, $stok, $filename);
                
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_message'] = 'Kue berhasil ditambahkan!';
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = 'Gagal menyimpan data: ' . mysqli_error($conn);
                    unlink($upload_path); // Hapus file jika gagal insert
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = 'Gagal mengupload foto!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kue - Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi "></i> Toko Roti
            </a>
            
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header ">
                        <h4 class="mb-0"><i class="bi "></i> Tambah Kue Baru</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php endif; ?>
                            
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Kue <span class="text-danger"></label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                                <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 5MB.</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kue <span class="text-danger"></label>
                                <input type="text" class="form-control" id="nama" name="nama" required 
                                       value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp) <span class="text-danger"></label>
                                <input type="number" class="form-control" id="harga" name="harga" required min="0"
                                       value="<?php echo isset($_POST['harga']) ? $_POST['harga'] : ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok <span class="text-danger"></label>
                                <input type="number" class="form-control" id="stok" name="stok" required min="0"
                                       value="<?php echo isset($_POST['stok']) ? $_POST['stok'] : ''; ?>">
                            </div>
                            
                            
                            <div class="d-flex justify-content align-items-center mb-4 ml-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi "></i> Tambah
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary" style="margin-left: 5px;">
                                    <i class="bi "></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>