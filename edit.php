<?php
// Mengaktifkan error reporting agar terpantau dengan jelas jika ada kendala
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// PERBAIKAN JALUR KONEKSI: Langsung menuju folder config tanpa tanda mundur /../
require_once __DIR__ . '/config/database.php';
$conn = getConnection();

// Mengambil ID data dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Menjalankan proses jika tombol "Update Data" diklik (Metode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap   = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
    $npm            = isset($_POST['npm']) ? trim($_POST['npm']) : '';
    $tanggal_lahir  = isset($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : '';
    $alamat         = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
    $nama_tempat    = isset($_POST['nama_tempat']) ? trim($_POST['nama_tempat']) : '';
    $catatan_alasan = isset($_POST['catatan_alasan']) ? trim($_POST['catatan_alasan']) : '';

    // Menggunakan Prepared Statement sesuai standar tugas kuliahmu
    $stmt = $conn->prepare("UPDATE data_tempat_favorit SET nama_lengkap=?, npm=?, tanggal_lahir=?, alamat=?, nama_tempat=?, catatan_alasan=? WHERE id=?");
    $stmt->bind_param("ssssssi", $nama_lengkap, $npm, $tanggal_lahir, $alamat, $nama_tempat, $catatan_alasan, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    // Selesai memperbarui, langsung dialihkan kembali ke halaman utama
    header("Location: dashboard.php");
    exit();
}

// Mengambil data lama dari database untuk dimasukkan ke dalam form input
$row = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM data_tempat_favorit WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
}

// Jika data ID tidak valid atau tidak ditemukan, kembali ke dashboard
if (!$row) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tempat Favorit</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f3e8ff; padding: 50px; display: flex; justify-content: center; }
        .box { background: white; padding: 35px; border-radius: 15px; max-width: 500px; width: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #6b21a8; margin-bottom: 20px; font-size: 22px; text-align: center; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568; font-size: 14px; }
        input, textarea { width: 100%; padding: 10px 12px; margin-bottom: 15px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-size: 14px; }
        input:focus, textarea:focus { border-color: #7c3aed; }
        textarea { height: 100px; resize: none; }
        .btn-group { display: flex; gap: 10px; }
        button { background: #7c3aed; color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 14px; }
        button:hover { background: #6d28d9; }
        .btn-batal { display: block; text-align: center; background: #e2e8f0; color: #475569; text-decoration: none; padding: 12px; width: 100%; border-radius: 8px; font-weight: bold; font-size: 14px; }
        .btn-batal:hover { background: #cbd5e1; }
    </style>
</head>
<body>

<div class="box">
    <h2>✏️ Edit Tempat Favorit</h2>
    <form method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($row['nama_lengkap']) ?>" required>
        
        <label>NPM</label>
        <input type="text" name="npm" value="<?= htmlspecialchars($row['npm']) ?>" required>
        
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" value="<?= htmlspecialchars($row['tanggal_lahir']) ?>" required>
        
        <label>Alamat</label>
        <input type="text" name="alamat" value="<?= htmlspecialchars($row['alamat']) ?>" required>
        
        <label>Nama Tempat Favorit</label>
        <input type="text" name="nama_tempat" value="<?= htmlspecialchars($row['nama_tempat']) ?>" required>
        
        <label>Alasan Memilih Tempat Ini</label>
        <textarea name="catatan_alasan" required><?= htmlspecialchars($row['catatan_alasan']) ?></textarea>
        
        <div class="btn-group">
            <a href="dashboard.php" class="btn-batal">Batal</a>
            <button type="submit">Update Data</button>
        </div>
    </form>
</div>

</body>
</html>
<?php $conn->close(); ?>