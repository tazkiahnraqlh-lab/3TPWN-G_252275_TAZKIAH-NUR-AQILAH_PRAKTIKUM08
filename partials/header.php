<?php
define("NAMA_APLIKASI", "Perpus Mini");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= NAMA_APLIKASI ?></title>

    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>

<header class="navbar">
    <a class="brand" href="index.php">
        <?= NAMA_APLIKASI ?>
    </a>

    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="tambah.php">Tambah Buku</a>

        <span class="akun">
            <?= htmlspecialchars($_SESSION["nama"]) ?> &middot;
            <a href="logout.php">Keluar</a>
        </span>
    </nav>
</header>

<div class="halaman">
