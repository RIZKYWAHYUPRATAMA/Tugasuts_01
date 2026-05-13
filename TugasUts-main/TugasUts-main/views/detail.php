<?php

require_once __DIR__ . '/../controllers/MahasiswaController.php';

$controller = new MahasiswaController();

$data = $controller->show($_GET['id']);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Detail Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h2 class="text-primary">
            Detail Mahasiswa
        </h2>

        <hr>

        <p><b>Nama:</b> <?= $data['nama_lengkap']; ?></p>

        <p><b>NIM:</b> <?= $data['nim']; ?></p>

        <p><b>Program Studi:</b> <?= $data['program_studi']; ?></p>

        <p><b>Angkatan:</b> <?= $data['angkatan']; ?></p>

        <a href="index.php"
           class="btn btn-secondary">

           Kembali

        </a>

    </div>

</div>

</body>
</html>