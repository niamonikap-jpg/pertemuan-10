# Pertemuan 10: UML Class Diagram dan Relasi Antarkelas

## Relasi Inti (Agregasi)
- **Kelas (`1`) o--- (`0..*`) Siswa**: `Kelas` menampung kumpulan objek `Siswa` melalui `tambahSiswa(Siswa $s)`. Objek `Siswa` tetap dapat berdiri sendiri di luar objek `Kelas` (karakteristik agregasi).

## Draf Narasi Kebutuhan & Noun Analysis (Proyek Kelompok)
Sistem informasi akademik sederhana membantu wali kelas dan pengelola sekolah mencatat data siswa, kelas, mata pelajaran, jadwal, serta kehadiran/penilaian. Dari narasi tersebut, kandidat class (noun) utama meliputi `Siswa`, `Kelas`, `Guru`, `MataPelajaran`, dan `Jadwal`, dengan relasi generalisasi (`Pegawai` -> `Guru`), realisasi/interface (`Notifikasi`), serta agregasi (`Kelas` memiliki banyak `Siswa`).

> Catatan: Sesuaikan nama anggota kelompok, file diagram (`.png` / `.drawio`), serta class tambahan pada diagram UML sesuai kesepakatan kelompok sebelum diunggah ke repository kelompok[span_2](start_span)[span_2](end_span).
> 
