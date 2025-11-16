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

$stmt = mysqli_prepare($connection, "SELECT foto FROM kue WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$kue = mysqli_fetch_assoc($result);

if ($kue) {
    $stmt = mysqli_prepare($connection, "DELETE FROM kue WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $foto_path = 'uploads/' . $kue['foto'];
        if (file_exists($foto_path)) {
            unlink($foto_path);
        }
        
        $_SESSION['success_message'] = 'Kue berhasil dihapus!';
    } else {
        $_SESSION['success_message'] = 'Gagal menghapus kue!';
    }
    
    mysqli_stmt_close($stmt);
}

header('Location: dashboard.php');
exit;
?>