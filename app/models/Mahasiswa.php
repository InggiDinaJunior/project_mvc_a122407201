<?php
// app/models/Mahasiswa.php
// MODEL = semua query database ada di sini, tidak boleh ada di tempat lain

class Mahasiswa
{
    private $conn;

    // Konstruktor menerima koneksi PDO dari luar
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // READ - Ambil semua data mahasiswa
    public function getAll()
    {
        $stmt = $this->conn->query("SELECT * FROM mahasiswa ORDER BY nim ASC");
        return $stmt->fetchAll();
    }

    // READ - Ambil satu data mahasiswa berdasarkan NIM
    public function getByNim($nim)
    {
        $stmt = $this->conn->prepare("SELECT * FROM mahasiswa WHERE nim = :nim");
        $stmt->execute([':nim' => $nim]);
        return $stmt->fetch();
    }

    // CREATE - Simpan data mahasiswa baru
    public function create($nim, $nama)
    {
        $stmt = $this->conn->prepare("INSERT INTO mahasiswa (nim, nama) VALUES (:nim, :nama)");
        return $stmt->execute([':nim' => $nim, ':nama' => $nama]);
    }

    // UPDATE - Ubah data mahasiswa berdasarkan NIM
    public function update($nim, $nama)
    {
        $stmt = $this->conn->prepare("UPDATE mahasiswa SET nama = :nama WHERE nim = :nim");
        return $stmt->execute([':nama' => $nama, ':nim' => $nim]);
    }

    // DELETE - Hapus data mahasiswa berdasarkan NIM
    public function delete($nim)
    {
        $stmt = $this->conn->prepare("DELETE FROM mahasiswa WHERE nim = :nim");
        return $stmt->execute([':nim' => $nim]);
    }
}
