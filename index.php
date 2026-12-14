<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898
// Pengujian relasi agregasi Kelas dan Siswa

require_once __DIR__ . '/Siswa.php';
require_once __DIR__ . '/Kelas.php';

$siswa1 = new Siswa('24001', 'Andi');
$siswa2 = new Siswa('24002', 'Nia Monika Putri');

$kelas = new Kelas('PTI-10');
$kelas->tambahSiswa($siswa1);
$kelas->tambahSiswa($siswa2);

echo "Nama Kelas: {$kelas->getNama()}\n";
echo "Jumlah Siswa: {$kelas->jumlahSiswa()}\n";
echo 'Daftar Nama Siswa: ' . implode(', ', $kelas->daftarNama()) . "\n";
