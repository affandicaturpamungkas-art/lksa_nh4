<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA') {
    die("Akses ditolak.");
}

$id_user = $_GET['id'] ?? '';
$sql = "SELECT * FROM User WHERE Id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$data_user = $result->fetch_assoc();

if (!$data_user) {
    die("Data pengguna tidak ditemukan.");
}

?>

<h1>Edit Pengguna</h1>
<form action="proses_pengguna.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($data_user['Id_user']); ?>">
    <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($data_user['Foto']); ?>">
    <label>Nama User:</label><br>
    <input type="text" name="nama_user" value="<?php echo htmlspecialchars($data_user['Nama_User']); ?>" required><br><br>
    <label>Jabatan:</label><br>
    <select name="jabatan" required>
        <option value="Pimpinan" <?php echo ($data_user['Jabatan'] == 'Pimpinan') ? 'selected' : ''; ?>>Pimpinan</option>
        <option value="Kepala LKSA" <?php echo ($data_user['Jabatan'] == 'Kepala LKSA') ? 'selected' : ''; ?>>Kepala LKSA</option>
        <option value="Pegawai" <?php echo ($data_user['Jabatan'] == 'Pegawai') ? 'selected' : ''; ?>>Pegawai</option>
        <option value="Petugas Kotak Amal" <?php echo ($data_user['Jabatan'] == 'Petugas Kotak Amal') ? 'selected' : ''; ?>>Petugas Kotak Amal</option>
    </select><br><br>
    <label>ID LKSA:</label><br>
    <input type="text" name="id_lksa" value="<?php echo htmlspecialchars($data_user['Id_lksa']); ?>"><br><br>
    <label>Foto Saat Ini:</label><br>
    <?php if ($data_user['Foto']) { ?>
        <img src="../assets/img/<?php echo htmlspecialchars($data_user['Foto']); ?>" alt="Foto Profil" style="width: 100px; height: 100px; object-fit: cover;"><br><br>
    <?php } else { ?>
        <p>Belum ada foto.</p>
    <?php } ?>
    <label>Unggah Foto Baru:</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>
    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="users.php" class="btn">Batal</a>
</form>

<?php
include '../includes/footer.php';
$conn->close();
?>