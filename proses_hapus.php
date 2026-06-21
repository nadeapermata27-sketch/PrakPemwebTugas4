<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($id > 0) {
        // Jalankan query hapus data dengan Prepared Statement
        $stmt = $conn->prepare("DELETE FROM data_tempat_favorit WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    
    $conn->close();
}

// Setelah berhasil menghapus, otomatis kembali ke halaman utama (dashboard.php)
header("Location: dashboard.php");
exit();