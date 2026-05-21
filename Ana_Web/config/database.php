<?php
/**
 * Konfigurasi Koneksi Database
 */

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'blogspot_db';

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($koneksi, 'utf8mb4');

// Set timezone ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

// Set timezone di database
mysqli_query($koneksi, "SET time_zone = '+07:00'");

// ============================================
// Fungsi Helper untuk Format Tanggal
// ============================================
function format_tanggal_lengkap($tanggal) {
    $hari_array = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan_array = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    $timestamp = strtotime($tanggal);
    $hari = $hari_array[date('w', $timestamp)];
    $tanggal_angka = date('d', $timestamp);
    $bulan = $bulan_array[intval(date('m', $timestamp))];
    $tahun = date('Y', $timestamp);
    
    return $hari . ', ' . intval($tanggal_angka) . ' ' . $bulan . ' ' . $tahun;
}

// Format tanggal dengan jam
function format_tanggal_jam($tanggal) {
    $format = format_tanggal_lengkap($tanggal);
    $jam = date('H:i', strtotime($tanggal));
    return $format . ' - ' . $jam;
}

?>
