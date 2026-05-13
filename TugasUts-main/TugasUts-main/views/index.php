<?php

require_once __DIR__ . '/../controllers/MahasiswaController.php';

$controller = new MahasiswaController();

if(isset($_POST['submit'])) {

    $controller->store($_POST);

    header("Location: index.php");
}

if(isset($_GET['delete'])) {

    $controller->destroy($_GET['delete']);

    header("Location: index.php");
}

$data = $controller->index();

?>

<!DOCTYPE html>
<html>
<head>

    <title>Sistem Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h2 class="text-primary mb-4">
            Sistem Informasi Mahasiswa
        </h2>

        <form method="POST">

            <div class="mb-3">

                <input type="text"
                       name="nama_lengkap"
                       class="form-control"
                       placeholder="Nama Lengkap">

            </div>

            <div class="mb-3">

                <input type="text"
                       name="nim"
                       class="form-control"
                       placeholder="NIM">

            </div>

            <div class="mb-3">

                <input type="text"
                       name="program_studi"
                       class="form-control"
                       placeholder="Program Studi">

            </div>

            <div class="mb-3">

                <input type="number"
                       name="angkatan"
                       class="form-control"
                       placeholder="Angkatan">

            </div>

            <button type="submit"
                    name="submit"
                    class="btn btn-primary">

                Simpan

            </button>

        </form>

    </div>

    <div class="card mt-4 p-4 shadow">

        <h3 class="mb-4">
            Daftar Mahasiswa
        </h3>

        <table class="table table-bordered table-hover">

            <tr class="table-dark">

                <th>ID</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Program Studi</th>
                <th>Angkatan</th>
                <th>Aksi</th>

            </tr>

            <?php while($row = $data->fetch(PDO::FETCH_ASSOC)) : ?>

            <tr>

                <td><?= $row['id']; ?></td>

                <td><?= $row['nama_lengkap']; ?></td>

                <td><?= $row['nim']; ?></td>

                <td><?= $row['program_studi']; ?></td>

                <td><?= $row['angkatan']; ?></td>

                <td>

                    <a href="detail.php?id=<?= $row['id']; ?>"
                       class="btn btn-info btn-sm">
                       Detail
                    </a>

                    <a href="edit.php?id=<?= $row['id']; ?>"
                       class="btn btn-warning btn-sm">
                       Edit
                    </a>

                    <a href="?delete=<?= $row['id']; ?>"
                       class="btn btn-danger btn-sm">
                       Hapus
                    </a>

                </td>

            </tr>

            <?php endwhile; ?>

        </table>

    </div>

</div>

</body>
</html>