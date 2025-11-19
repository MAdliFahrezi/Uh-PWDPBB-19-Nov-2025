<?php
include_once 'config.php';
include_once 'Dosen.php';

$database = new Database();
$db = $database->getConnection();
$dosen = new Dosen($db);

$dosen->nidn = isset($_GET['nidn']) ? $_GET['nidn'] : die('ERROR: NIDN tidak ditemukan.');

// Baca data dosen untuk mendapatkan info foto
if($dosen->readOne()) {
    // Hapus foto jika ada
    if(!empty($dosen->foto_dosen) && file_exists("uploads/{$dosen->foto_dosen}")) {
        unlink("uploads/{$dosen->foto_dosen}");
    }
    
    // Hapus data dari database
    if($dosen->delete()) {
        header("Location: list_dosen.php?message=deleted");
        exit();
    } else {
        die('Tidak dapat menghapus data dosen.');
    }
} else {
    die('Data dosen tidak ditemukan.');
}
?>