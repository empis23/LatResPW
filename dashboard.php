<?php

require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$query = "SELECT * FROM kue ORDER BY created_at DESC";
$result = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .card-img-top {
            height: 250px;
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-cake2"></i> Katalog Kue</h2>
    </div>
    
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['success_message']; 
                unset($_SESSION['success_message']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($kue = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="uploads/<?php echo htmlspecialchars($kue['foto']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($kue['nama']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($kue['nama']); ?></h5>
                                <p class="card-text">
                                    <strong>Harga:</strong> Rp <?php echo number_format($kue['harga'], 0, ',', '.'); ?><br>
                                    <strong>Stok:</strong> <?php echo $kue['stok']; ?> pcs
                                </p>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="d-flex justify-content align-items-center mb-4 ml-2">
                                    <a href="edit_kue.php?id=<?php echo $kue['id']; ?>" 
                                    class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="hapus_kue.php?id=<?php echo $kue['id']; ?>" 
                                    class="btn btn-danger btn-sm" style="margin-left: 5px;"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus kue ini?')">
                                       <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle"></i> Belum ada data kue. Silakan tambah kue baru.
                    </div>
                </div>
                <?php endif; ?>
                <div class="mb-3">
                    <a href="tambah_kue.php" class="btn btn-primary">
                        <i class="bi "></i> Tambah Kue
                    </a>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>