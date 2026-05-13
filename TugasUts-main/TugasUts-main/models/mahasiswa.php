<?php

require_once __DIR__ . '/../config/database.php';

class Mahasiswa {

    private $conn;
    private $table = "mahasiswa";

    public function __construct() {

        $database = new Database();
        $this->conn = $database->connect();
    }

    // tampil semua data
    public function getAll() {

        $query = "SELECT * FROM " . $this->table;

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt;
    }

    // tambah data
    public function create($data) {

        $query = "INSERT INTO mahasiswa
        (nama_lengkap, nim, program_studi, angkatan)
        VALUES
        (:nama_lengkap, :nim, :program_studi, :angkatan)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([

            ':nama_lengkap' => $data['nama_lengkap'],
            ':nim' => $data['nim'],
            ':program_studi' => $data['program_studi'],
            ':angkatan' => $data['angkatan']
        ]);
    }

    // hapus data
    public function delete($id) {

        $query = "DELETE FROM mahasiswa
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    // detail mahasiswa
    public function getById($id) {

        $query = "SELECT * FROM mahasiswa
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // update data
    public function update($id, $data) {

        $query = "UPDATE mahasiswa SET
                  nama_lengkap = :nama_lengkap,
                  nim = :nim,
                  program_studi = :program_studi,
                  angkatan = :angkatan
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([

            ':nama_lengkap' => $data['nama_lengkap'],
            ':nim' => $data['nim'],
            ':program_studi' => $data['program_studi'],
            ':angkatan' => $data['angkatan'],
            ':id' => $id
        ]);
    }
}
?>