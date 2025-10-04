<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Authorization check
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA' && $_SESSION['jabatan'] != 'Pegawai') {
    die("Akses ditolak.");
}

// Ambil data donatur untuk dropdown
$sql_donatur = "SELECT ID_donatur, Nama_Donatur FROM Donatur";
$result_donatur = $conn->query($sql_donatur);

?>

<h1>Input Sumbangan Baru</h1>
<p>Isi formulir di bawah ini untuk mencatat sumbangan baru.</p>
<form action="proses_sumbangan.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($_SESSION['id_user']); ?>">
    <input type="hidden" name="id_lksa" value="<?php echo htmlspecialchars($_SESSION['id_lksa']); ?>">

    <label>Pilih Donatur:</label><br>
    <select name="id_donatur" required>
        <option value="">-- Pilih Donatur --</option>
        <?php while ($row_donatur = $result_donatur->fetch_assoc()) { ?>
            <option value="<?php echo htmlspecialchars($row_donatur['ID_donatur']); ?>">
                <?php echo htmlspecialchars($row_donatur['Nama_Donatur']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <h2>Detail Sumbangan (dalam Rupiah)</h2>
    <label>Zakat Profesi:</label><br>
    <input type="number" name="zakat_profesi" value="0"><br><br>

    <label>Zakat Maal:</label><br>
    <input type="number" name="zakat_maal" value="0"><br><br>

    <label>Infaq:</label><br>
    <input type="number" name="infaq" value="0"><br><br>

    <label>Sedekah:</label><br>
    <input type="number" name="sedekah" value="0"><br><br>

    <label>Fidyah:</label><br>
    <input type="number" name="fidyah" value="0"><br><br>
    
    <label>Natura (Barang/Bukan Uang):</label><br>
    <input type="text" name="natura" placeholder="Contoh: 10 kg beras"><br><br>

    <button type="submit" class="btn btn-success">Simpan Sumbangan</button>
    <a href="sumbangan.php" class="btn">Batal</a>
</form>

<?php
include '../includes/footer.php';
$conn->close();
?>