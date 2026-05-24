<?php
// public/index.php
// FRONT CONTROLLER = satu-satunya pintu masuk aplikasi.
// Semua request masuk ke sini, lalu diarahkan ke Controller yang sesuai.

// -----------------------------------------------
// 1. Muat koneksi database
// -----------------------------------------------
require_once __DIR__ . '/../config/database.php';

// -----------------------------------------------
// 2. Muat Controller
// -----------------------------------------------
require_once __DIR__ . '/../app/controllers/MahasiswaController.php';

// -----------------------------------------------
// 3. Buat objek Controller, berikan koneksi PDO
// -----------------------------------------------
$controller = new MahasiswaController($conn);

// -----------------------------------------------
// 4. Baca parameter 'action' dari URL
//    Contoh URL: index.php?action=create
//    Jika tidak ada action, default ke 'index'
// -----------------------------------------------
$action = $_GET['action'] ?? 'index';

// -----------------------------------------------
// 5. Arahkan ke method Controller yang sesuai
// -----------------------------------------------
switch ($action) {
    case 'index':
        $controller->index();
        break;

    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store();
        break;

    case 'edit':
        $controller->edit();
        break;

    case 'update':
        $controller->update();
        break;

    case 'delete':
        $controller->delete();
        break;

    default:
        // Jika action tidak dikenal, kembali ke halaman utama
        header("Location: index.php?action=index");
        exit;
}
