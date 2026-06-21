<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Jalur config yang benar agar langsung terbaca tanpa error
require_once __DIR__ . '/config/database.php';

$conn = getConnection();

// Proses simpan data (Jika form di-submit)
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'tambah') {
    $nama_lengkap   = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
    $npm            = isset($_POST['npm']) ? trim($_POST['npm']) : '';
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

// Ambil data untuk tabel di bawah form
$result = $conn->query("SELECT * FROM data_tempat_favorit ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Website Tempat Favorit</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f3e8ff; display: flex; justify-content: center; align-items: flex-start; padding: 40px 20px; min-height: 100vh; }
        .main-wrapper { display: flex; gap: 30px; max-width: 1200px; width: 100%; }
        
        /* Card Kiri (Profil) - Dipertahankan Sesuai Gambar */
        .profile-card { background: white; width: 35%; padding: 40px 30px; border-radius: 20px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.05); height: fit-content; }
        .profile-img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #d8b4fe; margin-bottom: 20px; }
        .profile-card h2 { color: #6b21a8; font-size: 24px; margin-bottom: 15px; }
        .profile-card .npm { color: #555; font-size: 16px; margin-bottom: 15px; font-weight: 500; }
        .profile-card .bio { color: #8b5cf6; font-style: italic; font-size: 14px; line-height: 1.6; }

        /* Card Kanan (Form & Tabel) - Dipertahankan Sesuai Gambar */
        .content-card { background: white; width: 65%; padding: 35px; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 15px; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 14px; outline: none; transition: 0.3s; }
        .form-group input:focus, .form-group textarea:focus { border-color: #a855f7; box-shadow: 0 0 0 3px rgba(168,85,247,0.15); }
        .form-group textarea { height: 80px; resize: none; }
        
        .btn-submit { width: 100%; background: #7c3aed; color: white; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-bottom: 25px; }
        .btn-submit:hover { background: #6d28d9; }

        /* Tabel Data */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f3e8ff; color: #6b21a8; font-weight: bold; padding: 12px; text-align: left; font-size: 14px; }
        td { padding: 14px 12px; border-bottom: 1px solid #f3f4f6; font-size: 14px; color: #333; }
        tr:hover { background-color: #faf5ff; }
        
        /* Pengaturan Layout Kolom Aksi Supaya Ada Garis Miring "Edit / Hapus" */
        .action-links { display: flex; gap: 6px; align-items: center; font-size: 14px; }
        .btn-edit { text-decoration: none; font-weight: bold; color: #2563eb; }
        .btn-edit:hover { text-decoration: underline; }
        .divider { color: #555; font-weight: bold; }
        .btn-hapus { background: none; border: none; color: #dc2626; font-weight: bold; cursor: pointer; font-size: 14px; padding: 0; }
        .btn-hapus:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="main-wrapper">
    <div class="profile-card">
        <img src="img/nadeani.jpeg" alt="Foto Profil" class="profile-img">
        <h2>Nadea Permata Sari Nasution</h2>
        <p class="npm">NPM: 243510042</p>
        <p class="bio">Selamat datang di website tempat favorit! Enjoy yah!!</p>
    </div>

    <div class="content-card">
        <form method="POST" action="dashboard.php">
            <input type="hidden" name="action" value="tambah">
            
            <div class="form-group">
                <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
            </div>
            <div class="form-group">
                <input type="text" name="npm" placeholder="Masukkan NPM Anda" value="243510042" required>
            </div>
            <div class="form-group">
                <input type="date" name="tanggal_lahir" required>
            </div>
            <div class="form-group">
                <input type="text" name="alamat" placeholder="Alamat" required>
            </div>
            <div class="form-group">
                <input type="text" name="nama_tempat" placeholder="Tempat Favorit" required>
            </div>
            <div class="form-group">
                <textarea name="catatan_alasan" placeholder="Alasan..." required></textarea>
            </div>
            <button type="submit" class="btn-submit">Simpan Data</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NPM</th>
                    <th>Tgl Lahir</th>
                    <th>Alamat</th>
                    <th>Tempat</th>
                    <th>Alasan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['npm']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal_lahir']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td><?= htmlspecialchars($row['nama_tempat']) ?></td>
                        <td><?= htmlspecialchars($row['catatan_alasan']) ?></td>
                        <td>
                            <div class="action-links">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                                
                                <span class="divider">/</span>
                                
                                <form action="proses_hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: #a1a1aa; padding: 20px;">Belum ada data tempat favorit.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
<?php $conn->close(); ?>