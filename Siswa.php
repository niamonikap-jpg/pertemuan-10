<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898
// Lab Sheet Pertemuan 10: UML Class Diagram dan Relasi Antarkelas (Agregasi)

class Siswa
{
    public function __construct(
        private string $nis,
        private string $nama,
    ) {
    }

    public function getNis(): string
    {
        return $this->nis;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}
