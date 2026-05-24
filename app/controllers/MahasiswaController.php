<?php
// app/controllers/MahasiswaController.php
// CONTROLLER = pengatur alur. Menerima request → memanggil Model → mengirim data ke View

require_once __DIR__ . '/../../app/models/Mahasiswa.php';

class MahasiswaController
{
    private $model;

    public function __construct($conn)
    {
        // Controller membuat objek Model dan menyimpannya
        $this->model = new Mahasiswa($conn);
    }

    // -------------------------
    // READ - Tampilkan semua data
    // -------------------------
    public function index()
    {
        // 1. Minta data ke Model
        $data = $this->model->getAll();

        // 2. Kirim data ke View untuk ditampilkan
        require_once __DIR__ . '/../../app/views/mahasiswa/index.php';
    }

    // -------------------------
    // CREATE - Tampilkan form tambah
    // -------------------------
    public function create()
    {
        require_once __DIR__ . '/../../app/views/mahasiswa/create.php';
    }

    // -------------------------
    // CREATE - Proses simpan data baru
    // -------------------------
    public function store()
    {
        $nim  = trim($_POST['nim']);
        $nama = trim($_POST['nama']);

        // Validasi sederhana: jangan sampai kosong
        if (empty($nim) || empty($nama)) {
            die("NIM dan Nama tidak boleh kosong.");
        }

        // Perintahkan Model untuk menyimpan
        $this->model->create($nim, $nama);

        // Setelah selesai, kembali ke halaman daftar
        header("Location: index.php?action=index");
        exit;
    }

    // -------------------------
    // UPDATE - Tampilkan form edit
    // -------------------------
    public function edit()
    {
        $nim = $_GET['nim'];

        // Ambil data yang akan diedit dari Model
        $mahasiswa = $this->model->getByNim($nim);

        if (!$mahasiswa) {
            die("Data tidak ditemukan.");
        }

        require_once __DIR__ . '/../../app/views/mahasiswa/edit.php';
    }

    // -------------------------
    // UPDATE - Proses simpan perubahan
    // -------------------------
    public function update()
    {
        $nim  = $_POST['nim'];
        $nama = trim($_POST['nama']);

        if (empty($nama)) {
            die("Nama tidak boleh kosong.");
        }

        // Perintahkan Model untuk mengupdate
        $this->model->update($nim, $nama);

        header("Location: index.php?action=index");
        exit;
    }

    // -------------------------
    // DELETE - Hapus data
    // -------------------------
    public function delete()
    {
        $nim = $_GET['nim'];

        // Perintahkan Model untuk menghapus
        $this->model->delete($nim);

        header("Location: index.php?action=index");
        exit;
    }
}
