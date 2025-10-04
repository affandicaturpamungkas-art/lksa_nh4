<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA') {
    die("Akses ditolak.");
}

$id_kwitansi = $_GET['id'] ?? '';
if (empty($id_kwitansi)) {
    die("ID Kwitansi tidak ditemukan.");
}

$sql = "SELECT * FROM Sumbangan WHERE ID_Kwitansi_ZIS = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_kwitansi);
$stmt->execute();
$result = $stmt->get_result();
$data_sumbangan = $result->fetch_assoc();

if (!$data_sumbangan) {
    die("Data sumbangan tidak ditemukan.");
}

?>

<h1>Edit Nominal Sumbangan</h1>
<p>Koreksi nominal sumbangan untuk kwitansi: <?php echo htmlspecialchars($data_sumbangan['ID_Kwitansi_ZIS']); ?></p>

<form action="proses_edit_sumbangan.php" method="POST">
    <input type="hidden" name="id_kwitansi" value="<?php echo htmlspecialchars($data_sumbangan['ID_Kwitansi_ZIS']); ?>">
    
    <label>Zakat Profesi:</label><br>
    <input type="number" name="zakat_profesi" value="<?php echo htmlspecialchars($data_sumbangan['Zakat_Profesi']); ?>"><br><br>

    <label>Zakat Maal:</label><br>
    <input type="number" name="zakat_maal" value="<?php echo htmlspecialchars($data_sumbangan['Zakat_Maal']); ?>"><br><br>

    <label>Infaq:</label><br>
    <input type="number" name="infaq" value="<?php echo htmlspecialchars($data_sumbangan['Infaq']); ?>"><br><br>

    <label>Sedekah:</label><br>
    <input type="number" name="sedekah" value="<?php echo htmlspecialchars($data_sumbangan['Sedekah']); ?>"><br><br>

    <label>Fidyah:</label><br>
    <input type="number" name="fidyah" value="<?php echo htmlspecialchars($data_sumbangan['Fidyah']); ?>"><br><br>
    
    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="verifikasi-donasi.php" class="btn">Batal</a>
</form>

<?php
include '../includes/footer.php';
$conn->close();
?>