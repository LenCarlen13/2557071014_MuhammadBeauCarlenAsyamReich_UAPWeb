<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('NAMA_EVENT', 'SIM-EVENT: Tech Seminar & Workshop HMJ Ilkom Unila 2026');
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'db_uap_simevent';

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$daftar_instansi = [
    "Universitas Lampung",
    "Institut Teknologi Sumatera (ITERA)",
    "Politeknik Negeri Lampung (Polinela)",
    "Universitas Teknokrat Indonesia",
    "Umum / Perusahaan"
];

$daftar_sesi = [
    "Seminar Nasional AI",
    "Workshop Web Modern",
    "Workshop Keamanan Siber",
    "Kompetisi UI/UX"
];

function getHeaderInfo() {
    global $conn;
    $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peserta_event");
    $data = mysqli_fetch_assoc($query);
    return NAMA_EVENT . " | Total Pendaftar: " . ($data['total'] ?? 0) . " Peserta";
}

function nomorUrut() {
    static $nomor = 0;
    $nomor++;
    return $nomor;
}
?>
