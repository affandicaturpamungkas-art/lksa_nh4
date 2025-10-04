<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Authorization check: Hanya Pimpinan, Kepala LKSA, dan Petugas Kotak Amal yang bisa mengakses
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA' && $_SESSION['jabatan'] != 'Petugas Kotak Amal') {
    die("Akses ditolak.");
}

// Ambil ID pengguna dan LKSA dari sesi
$id_user = $_SESSION['id_user'];
$id_lksa = $_SESSION['id_lksa'];

?>

<h1>Tambah Kotak Amal Baru</h1>
<p>Isi formulir di bawah ini untuk mendaftarkan kotak amal baru.</p>
<form action="proses_kotak_amal.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($id_user); ?>">
    <input type="hidden" name="id_lksa" value="<?php echo htmlspecialchars($id_lksa); ?>">

    <label>Nama Toko:</label><br>
    <input type="text" name="nama_toko" required><br><br>

    <label>Alamat Toko:</label><br>
    <input type="text" name="alamat_toko" required><br><br>

    <label>Nama Pemilik:</label><br>
    <input type="text" name="nama_pemilik"><br><br>

    <label>Nomor WA Pemilik:</label><br>
    <input type="text" name="wa_pemilik"><br><br>
    
    <label>Email Pemilik:</label><br>
    <input type="email" name="email_pemilik"><br><br>

    <label>Jadwal Pengambilan:</label><br>
    <div>
        <input type="checkbox" name="jadwal_pengambilan[]" value="Senin">Senin
        <input type="checkbox" name="jadwal_pengambilan[]" value="Selasa">Selasa
        <input type="checkbox" name="jadwal_pengambilan[]" value="Rabu">Rabu
        <input type="checkbox" name="jadwal_pengambilan[]" value="Kamis">Kamis
        <input type="checkbox" name="jadwal_pengambilan[]" value="Jumat">Jumat
        <input type="checkbox" name="jadwal_pengambilan[]" value="Sabtu">Sabtu
        <input type="checkbox" name="jadwal_pengambilan[]" value="Minggu">Minggu
    </div><br>
    
    <label>Link Google Maps:</label><br>
    <input type="text" name="gmaps_alamat" placeholder="Salin tautan dari fitur 'Bagikan' Google Maps di sini"><br><br>

    <label>Keterangan:</label><br>
    <textarea name="keterangan" rows="4" cols="50"></textarea><br><br>

    <label>Unggah Foto:</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>
    
    <button type="submit" class="btn btn-success">Simpan Kotak Amal</button>
    <a href="kotak-amal.php" class="btn">Batal</a>
</form>

<?php
include '../includes/footer.php';
$conn->close();
?>