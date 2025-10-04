<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Verifikasi otorisasi: Hanya Pimpinan, Kepala LKSA, dan Pegawai yang bisa mengakses halaman ini.
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA' && $_SESSION['jabatan'] != 'Pegawai') {
    die("Akses ditolak.");
}

$id_donatur = $_GET['id'] ?? '';
if (empty($id_donatur)) {
    die("ID donatur tidak ditemukan.");
}

// Ambil data donatur dari database
$sql = "SELECT * FROM Donatur WHERE ID_donatur = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_donatur);
$stmt->execute();
$result = $stmt->get_result();
$data_donatur = $result->fetch_assoc();

if (!$data_donatur) {
    die("Data donatur tidak ditemukan.");
}
?>

<h1>Edit Data Donatur</h1>
<form action="proses_edit_donatur.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_donatur" value="<?php echo htmlspecialchars($data_donatur['ID_donatur']); ?>">
    
    <label>Nama Donatur:</label><br>
    <input type="text" name="nama_donatur" value="<?php echo htmlspecialchars($data_donatur['Nama_Donatur']); ?>" required><br><br>
    
    <label>Nomor WhatsApp:</label><br>
    <input type="text" name="no_wa" value="<?php echo htmlspecialchars($data_donatur['NO_WA']); ?>"><br><br>
    
    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($data_donatur['Email']); ?>"><br><br>
    
    <label>Alamat Lengkap:</label><br>
    <textarea name="alamat_lengkap" rows="4" cols="50"><?php echo htmlspecialchars($data_donatur['Alamat_Lengkap']); ?></textarea><br><br>
    
    <label>Status Donasi:</label><br>
    <select name="status_donasi">
        <option value="Rutin" <?php echo ($data_donatur['Status'] == 'Rutin') ? 'selected' : ''; ?>>Rutin</option>
        <option value="Insidental" <?php echo ($data_donatur['Status'] == 'Insidental') ? 'selected' : ''; ?>>Insidental</option>
    </select><br><br>
    
    <label>Foto:</label><br>
    <?php if ($data_donatur['Foto']) { ?>
        <img src="../assets/img/<?php echo htmlspecialchars($data_donatur['Foto']); ?>" alt="Foto Donatur" style="width: 100px; height: 100px; object-fit: cover;"><br>
    <?php } ?>
    <input type="file" name="foto" accept="image/*"><br><br>
    
    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="donatur.php" class="btn">Batal</a>
</form>

<?php
include '../includes/footer.php';
$conn->close();
?>