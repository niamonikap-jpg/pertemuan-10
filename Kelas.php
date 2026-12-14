<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898
// Lab Sheet Pertemuan 10: Relasi Agregasi Kelas (1) -> Siswa (0..*)

require_once __DIR__ . '/Siswa.php';

class Kelas
{
    /** @var array<int, Siswa> */
    private array $daftarSiswa = [];

    public function __construct(
        private string $nama,
    ) {
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function tambahSiswa(Siswa $s): void
    {
        $this->daftarSiswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }

    /** @return array<int, string> */
    public function daftarNama(): array
    {
        return array_map(
            static fn (Siswa $siswa): string => $siswa->getNama(),
            $this->daftarSiswa
        );
    }
}
