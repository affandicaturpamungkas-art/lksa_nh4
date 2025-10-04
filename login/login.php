<?php
session_start();
include '../config/database.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $credential = $_POST['credential'] ?? '';

    // Coba login sebagai User (Pimpinan, Kepala LKSA, dll.)
    $sql_user = "SELECT * FROM User WHERE Nama_User = ? AND Password = ?";
    $stmt_user = $conn->prepare($sql_user);
    $stmt_user->bind_param("ss", $username, $credential);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();

    if ($result_user->num_rows > 0) {
        $user = $result_user->fetch_assoc();
        $_SESSION['loggedin'] = true;
        $_SESSION['id_user'] = $user['Id_user'];
        $_SESSION['id_lksa'] = $user['Id_lksa'];
        $_SESSION['jabatan'] = $user['Jabatan'];
        header("Location: ../index.php");
        exit;
    }

    // Coba login sebagai Donatur
    $sql_donatur = "SELECT * FROM Donatur WHERE Nama_Donatur = ? AND NO_WA = ?";
    $stmt_donatur = $conn->prepare($sql_donatur);
    $stmt_donatur->bind_param("ss", $username, $credential);
    $stmt_donatur->execute();
    $result_donatur = $stmt_donatur->get_result();

    if ($result_donatur->num_rows > 0) {
        $donatur = $result_donatur->fetch_assoc();
        $_SESSION['id_donatur'] = $donatur['ID_donatur'];
        $_SESSION['nama_donatur'] = $donatur['Nama_Donatur'];
        $_SESSION['is_donatur'] = true;
        header("Location: ../pages/dashboard_donatur.php");
        exit;
    }

    // Coba login sebagai Pemilik Kotak Amal
    $sql_pemilik = "SELECT ID_KotakAmal, Nama_Pemilik FROM KotakAmal WHERE Nama_Pemilik = ? AND WA_Pemilik = ?";
    $stmt_pemilik = $conn->prepare($sql_pemilik);
    $stmt_pemilik->bind_param("ss", $username, $credential);
    $stmt_pemilik->execute();
    $result_pemilik = $stmt_pemilik->get_result();
    
    if ($result_pemilik->num_rows > 0) {
        $pemilik = $result_pemilik->fetch_assoc();
        $_SESSION['id_kotak_amal'] = $pemilik['ID_KotakAmal'];
        $_SESSION['nama_pemilik'] = $pemilik['Nama_Pemilik'];
        $_SESSION['is_pemilik_kotak_amal'] = true;
        header("Location: ../pages/dashboard_pemilik_kotak_amal.php");
        exit;
    }

    $error = "Kredensial login salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Sistem</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="left-content">
        <h1>LKSA YAYASAN NUR HIDAYAH</h1>
    </div>
    <div class="right-content">
        <div class="login-container">
            <h2>Login</h2>
            <?php if (!empty($error)) { echo "<p class='error-message'>$error</p>"; } ?>
            <form method="post" action="">
                <div class="form-group">
                    <label for="username">Username / Nama Donatur / Nama Pemilik:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="credential">Password atau Nomor WhatsApp:</label>
                    <input type="text" id="credential" name="credential" required>
                </div>
                <button type="submit" class="btn-login">Login</button>
            </form>
        </div>
    </div>
</body>
</html>