<?php

require_once __DIR__ . '/../controllers/MahasiswaController.php';

$controller = new MahasiswaController();

$id = $_GET['id'];

$data = $controller->show($id);

if(isset($_POST['update'])) {

    $controller->edit($id, $_POST);

    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h2 class="text-warning">
            Edit Mahasiswa
        </h2>

        <form method="POST">

            <div class="mb-3">

                <input type="text"
                       name="nama_lengkap"
                       class="form-control"
                       value="<?= $data['nama_lengkap']; ?>">

            </div>

            <div class="mb-3">

                <input type="text"
                       name="nim"
                       class="form-control"
                       value="<?= $data['nim']; ?>">

            </div>

            <div class="mb-3">

                <input type="text"
                       name="program_studi"
                       class="form-control"
                       value="<?= $data['program_studi']; ?>">

            </div>

            <div class="mb-3">

                <input type="number"
                       name="angkatan"
                       class="form-control"
                       value="<?= $data['angkatan']; ?>">

            </div>

            <button type="submit"
                    name="update"
                    class="btn btn-warning">

                Update

            </button>

            <a href="index.php"
               class="btn btn-secondary">

               Kembali

            </a>

        </form>

    </div>

</div>

</body>
</html>