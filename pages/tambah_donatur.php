<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Authorization check: Semua yang terkait dengan donasi ZIS
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA' && $_SESSION['jabatan'] != 'Pegawai') {
    die("Akses ditolak.");
}
?>

<h1>Tambah Donatur Baru</h1>
<form action="proses_donatur.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="tambah">
    <input type="hidden" name="id_lksa" value="<?php echo htmlspecialchars($_SESSION['id_lksa']); ?>">
    <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($_SESSION['id_user']); ?>">
    
    <label>Nama Donatur:</label><br>
    <input type="text" name="nama_donatur" required><br><br>
    
    <label>Nomor WhatsApp:</label><br>
    <input type="text" name="no_wa"><br><br>
    
    <label>Email:</label><br>
    <input type="email" name="email"><br><br>
    
    <label>Alamat Lengkap:</label><br>
    <textarea name="alamat_lengkap" rows="4" cols="50"></textarea><br><br>
    
    <label>Status Donasi:</label><br>
    <select name="status_donasi">
        <option value="Rutin">Rutin</option>
        <option value="Insidental">Insidental</option>
    </select><br><br>
    
    <label>Foto (Opsional):</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>
    
    <button type="submit" class="btn btn-success">Simpan Donatur</button>
    <a href="donatur.php" class="btn">Batal</a>
</form>

<?php
include '../includes/footer.php';
$conn->close();
?>