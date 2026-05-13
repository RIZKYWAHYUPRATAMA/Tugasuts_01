<?php

require_once __DIR__ . '/../models/Mahasiswa.php';

class MahasiswaController {

    private $model;

    public function __construct() {

        $this->model = new Mahasiswa();
    }

    public function index() {

        return $this->model->getAll();
    }

    public function store($data) {

        if(empty($data['nama_lengkap'])) {
            die("Nama wajib diisi");
        }

        if(empty($data['nim'])) {
            die("NIM wajib diisi");
        }

        if(empty($data['program_studi'])) {
            die("Program Studi wajib diisi");
        }

        if(empty($data['angkatan'])) {
            die("Angkatan wajib diisi");
        }

        return $this->model->create($data);
    }

    public function destroy($id) {

        return $this->model->delete($id);
    }

    public function show($id) {

        return $this->model->getById($id);
    }

    public function edit($id, $data) {

        return $this->model->update($id, $data);
    }
}
?>