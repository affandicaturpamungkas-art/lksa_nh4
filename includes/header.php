<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi ZIS dan Kotak Amal</title>
    <style>
        body { font-family: sans-serif; margin: 0; display: flex; }
        .content { flex: 1; padding: 20px; }
        .sidebar { width: 200px; background: #f4f4f4; padding: 20px; }
        .sidebar a { display: block; padding: 10px; margin-bottom: 5px; text-decoration: none; color: #333; }
        .sidebar a:hover { background: #ddd; }
        .btn { padding: 8px 12px; border: none; cursor: pointer; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .btn-success { background: #28a745; }
        .btn-danger { background: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    </style>
    <?php
        // Menggunakan jalur absolut yang benar
        $base_url = "http://" . $_SERVER['HTTP_HOST'] . "/lksa_nh/";
    ?>
</head>
<body>