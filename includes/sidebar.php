<div class="sidebar">
    <h3>Menu</h3>
    <a href="<?php echo $base_url; ?>index.php">Dashboard</a>
    <?php if ($_SESSION['jabatan'] == 'Pimpinan' && $_SESSION['id_lksa'] == 'Pimpinan_Pusat') { ?>
        <a href="<?php echo $base_url; ?>pages/lksa.php">Manajemen LKSA</a>
        <a href="<?php echo $base_url; ?>pages/tambah_pimpinan.php">Tambah Pimpinan Baru</a>
    <?php } ?>
    <?php if ($_SESSION['jabatan'] == 'Pimpinan' || $_SESSION['jabatan'] == 'Kepala LKSA') { ?>
        <a href="<?php echo $base_url; ?>pages/users.php">Manajemen Pengguna</a>
    <?php } ?>
    <?php if ($_SESSION['jabatan'] == 'Pimpinan' || $_SESSION['jabatan'] == 'Kepala LKSA' || $_SESSION['jabatan'] == 'Pegawai') { ?>
        <a href="<?php echo $base_url; ?>pages/donatur.php">Manajemen Donatur ZIS</a>
        <a href="<?php echo $base_url; ?>pages/sumbangan.php">Manajemen Sumbangan</a>
        <?php if ($_SESSION['jabatan'] == 'Pimpinan' || $_SESSION['jabatan'] == 'Kepala LKSA') { ?>
            <a href="<?php echo $base_url; ?>pages/verifikasi-donasi.php">Verifikasi Donasi</a>
        <?php } ?>
    <?php } ?>
    <?php if ($_SESSION['jabatan'] == 'Pimpinan' || $_SESSION['jabatan'] == 'Kepala LKSA' || $_SESSION['jabatan'] == 'Petugas Kotak Amal') { ?>
        <a href="<?php echo $base_url; ?>pages/kotak-amal.php">Manajemen Kotak Amal</a>
        <a href="<?php echo $base_url; ?>pages/dana-kotak-amal.php">Pengambilan Kotak Amal</a>
    <?php } ?>
    <a href="<?php echo $base_url; ?>login/logout.php">Logout</a>
</div>
<div class="content">