<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA') {
    die("Akses ditolak.");
}

$sql_lksa = "SELECT Id_lksa FROM LKSA";
$result_lksa = $conn->query($sql_lksa);

?>

<h1>Tambah Pengguna Baru</h1>
<form action="proses_pengguna.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="tambah">
    <label>Nama User:</label><br>
    <input type="text" name="nama_user" required><br><br>
    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    <label>Jabatan:</label><br>
    <select name="jabatan" required>
        <?php if ($_SESSION['jabatan'] == 'Pimpinan') { ?>
            <option value="Pimpinan">Pimpinan</option>
            <option value="Kepala LKSA">Kepala LKSA</option>
            <option value="Pegawai">Pegawai</option>
            <option value="Petugas Kotak Amal">Petugas Kotak Amal</option>
        <?php } elseif ($_SESSION['jabatan'] == 'Kepala LKSA') { ?>
            <option value="Pegawai">Pegawai</option>
            <option value="Petugas Kotak Amal">Petugas Kotak Amal</option>
        <?php } ?>
    </select><br><br>
    <label>ID LKSA:</label><br>
    <?php if ($_SESSION['jabatan'] == 'Kepala LKSA') { ?>
        <input type="text" name="id_lksa" value="<?php echo $_SESSION['id_lksa']; ?>" readonly required><br><br>
    <?php } else { ?>
        <select name="id_lksa" required>
            <option value="">-- Pilih LKSA --</option>
            <?php while ($row_lksa = $result_lksa->fetch_assoc()) { ?>
                <option value="<?php echo htmlspecialchars($row_lksa['Id_lksa']); ?>">
                    <?php echo htmlspecialchars($row_lksa['Id_lksa']); ?>
                </option>
            <?php } ?>
        </select><br><br>
    <?php } ?>
    <label>Foto:</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="users.php" class="btn">Batal</a>
</form>

<?php
include '../includes/footer.php';
$conn->close();
?>