<!DOCTYPE html>
<html>
<head>
    <title>Rental Mobil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/mobil">
            🚗 Rental Mobil
        </a>

<div class="d-flex align-items-center gap-2">

<?php if (session()->get('logged_in')) : ?>

    <?php if (session()->get('role') == 'admin') : ?>

        <!-- MENU KHUSUS ADMIN -->
        <a href="/mobil" class="btn btn-outline-light btn-sm">
            Data Mobil
        </a>

        <a href="/transaksi" class="btn btn-outline-light btn-sm">
            Transaksi
        </a>

    <?php elseif (session()->get('role') == 'customer') : ?>

        <!-- MENU KHUSUS CUSTOMER -->
        <a href="/transaksi" class="btn btn-outline-light btn-sm">
            Transaksi Saya
        </a>

    <?php endif; ?>

    <span class="text-white ms-3">
        👤 <?= session()->get('username'); ?>
        (<?= session()->get('role'); ?>)
            </span>

            <a href="/logout" class="btn btn-danger btn-sm ms-2">
            Logout
            </a>

            <?php else : ?>

            <a href="/login" class="btn btn-outline-light btn-sm">
            Login
            </a>

            <a href="/register" class="btn btn-primary btn-sm ms-2">
             Register
            </a>

            <?php endif; ?>
            </div>
        </nav>

            <div class="container mt-5">
        <?= $this->renderSection('content') ?>
    </div>

</body>
</html>