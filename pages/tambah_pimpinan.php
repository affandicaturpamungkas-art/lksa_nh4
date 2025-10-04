<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SESSION['jabatan'] != 'Pimpinan') {
    die("Akses ditolak.");
}
?>

<h1>Tambah Akun Pimpinan Baru</h1>
<p>Isi formulir di bawah ini. ID LKSA yang Anda masukkan akan dibuat jika belum ada.</p>
<form action="proses_pimpinan.php" method="POST" enctype="multipart/form-data">
    <h2>Data Pimpinan</h2>
    <label>Nama User:</label><br>
    <input type="text" name="nama_user" required><br><br>
    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    <label>Jabatan:</label><br>
    <input type="text" name="jabatan" value="Pimpinan" readonly><br><br>
    <label>Foto:</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>

    <h2>Data LKSA Pimpinan</h2>
    <p>Data ini akan digunakan untuk membuat entri LKSA jika ID LKSA belum ada. Masukkan ID LKSA yang unik.</p>
    <label>ID LKSA:</label><br>
    <input type="text" name="id_lksa" placeholder="Contoh: Pimpinan_Pusat" required><br><br>
    <label>Alamat:</label><br>
    <input type="text" name="alamat"><br><br>
    <label>Nomor WA:</label><br>
    <input type="text" name="nomor_wa"><br><br>
    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="users.php" class="btn">Batal</a>
</form>

<?php
include '../includes/footer.php';
$conn->close();
?>