<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    $nama_lengkap   = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
    $npm            = "243510042"; 
    $tanggal_lahir  = isset($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : '';
    $alamat         = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
    $nama_tempat    = isset($_POST['nama_tempat']) ? trim($_POST['nama_tempat']) : '';
    $catatan_alasan = isset($_POST['catatan_alasan']) ? trim($_POST['catatan_alasan']) : '';

    $stmt = $conn->prepare("INSERT INTO data_tempat_favorit (nama_lengkap, npm, tanggal_lahir, alamat, nama_tempat, catatan_alasan) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nama_lengkap, $npm, $tanggal_lahir, $alamat, $nama_tempat, $catatan_alasan);
    $stmt->execute();
    $stmt->close();
    
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <style>
        body { font-family: sans-serif; background: #f3e8ff; padding: 50px; display: flex; justify-content: center; }
        .box { background: white; padding: 30px; border-radius: 15px; max-width: 500px; width: 100%; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        h2 { color: #6b21a8; margin-bottom: 20px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; }
        button { background: #7c3aed; color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
<div class="box">
    <h2>➕ Tambah Tempat Favorit</h2>
    <form method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input type="text" name="npm" value="243510042" readonly style="background: #eee;">
        <input type="date" name="tanggal_lahir" required>
        <input type="text" name="alamat" placeholder="Alamat" required>
        <input type="text" name="nama_tempat" placeholder="Nama Tempat Favorit" required>
        <textarea name="catatan_alasan" placeholder="Alasan Memilih Tempat Ini" required></textarea>
        <button type="submit">Simpan Data</button>
    </form>
</div>
</body>
</html>