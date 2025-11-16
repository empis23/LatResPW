<?php
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = $_GET['id'];
$error = '';
$success = '';

$stmt = mysqli_prepare($connection, "SELECT * FROM kue WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$kue = mysqli_fetch_assoc($result);

if (!$kue) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $foto_lama = $kue['foto'];
    
    if (empty($nama) || empty($harga) || empty($stok)) {
        $error = 'Semua field harus diisi!';
    } elseif (!is_numeric($harga) || $harga <= 0) {
        $error = 'Harga tidak boleh negatif!';
    } elseif (!is_numeric($stok) || $stok < 0) {
        $error = 'Stok harus berupa angka!';
    } else {
        $filename = $foto_lama;
        
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] != UPLOAD_ERR_NO_FILE) {
            $foto = $_FILES['foto'];
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; 
            
            if (!in_array($foto['type'], $allowed_types)) {
                $error = 'Format foto harus JPG, PNG, atau GIF!';
            } elseif ($foto['size'] > $max_size) {
                $error = 'Ukuran foto maksimal 5MB!';
            } else {
                $extension = pathinfo($foto['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '_' . time() . '.' . $extension;
                $upload_path = 'uploads/' . $filename;
                
                if (move_uploaded_file($foto['tmp_name'], $upload_path)) {
                    if (file_exists('uploads/' . $foto_lama)) {
                        unlink('uploads/' . $foto_lama);
                    }
                } else {
                    $error = 'Gagal mengupload foto!';
                }
            }
        }
        
        if (empty($error)) {
            $stmt = mysqli_prepare($connection, "UPDATE kue SET nama = ?, harga = ?, stok = ?, foto = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "siisi", $nama, $harga, $stok, $filename, $id);
            
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success_message'] = 'Kue berhasil diupdate!';
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Gagal mengupdate data: ' . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kue - Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .current-image {
            max-width: 300px;
            max-height: 300px;
            object-fit: cover;
        }
    </style>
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
                        <h4 class="mb-0"><i class="bi "></i> Edit Kue</h4>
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
                                <label class="form-label">Foto Lama: </label><br>
                                <img src="uploads/<?php echo htmlspecialchars($kue['foto']); ?>" 
                                     alt="<?php echo htmlspecialchars($kue['nama']); ?>" 
                                     class="current-image img-thumbnail">
                            </div>
                            
                            <div class="mb-3">
                                <label for="foto" class="form-label">Ganti Foto (Opsional)</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Format: JPG, PNG, GIF. Maksimal 5MB.</small>
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kue <span class="text-danger"></label>
                                <input type="text" class="form-control" id="nama" name="nama" required 
                                       value="<?php echo htmlspecialchars($kue['nama']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp) <span class="text-danger"></label>
                                <input type="number" class="form-control" id="harga" name="harga" required min="0"
                                       value="<?php echo $kue['harga']; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok <span class="text-danger"></label>
                                <input type="number" class="form-control" id="stok" name="stok" required min="0"
                                       value="<?php echo $kue['stok']; ?>">
                            </div>
                            
                            
                            <div class="d-flex justify-content align-items-center mb-4 ml-2">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi "></i> Simpan Perubahan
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