# SI-Surat - Sistem Informasi Manajemen Surat Desa

Aplikasi web untuk manajemen surat menyurat di kantor desa. Dibangun menggunakan Laravel, PHP 8.2, dan MySQL.

---

## Fitur Utama

- Login multi-role (Admin, Kepala Desa, User)
- Dashboard statistik surat
- Buat surat keluar dengan nomor otomatis
- Input surat masuk & disposisi ke penerima (tag ke Kepdes/Sekdes/dll)
- Cetak surat ke PDF dengan kop surat & template
- Kelola kategori surat (23 jenis surat desa)
- Kelola template surat per kategori (bisa edit body surat)
- Pengaturan kop surat & tanda tangan
- Manajemen pengguna
- Notifikasi surat masuk belum dibaca
- Upload file lampiran

---

## Teknologi

| Komponen | Versi |
|----------|-------|
| PHP | 8.2 |
| Laravel | 12.x |
| MySQL/MariaDB | 10.4+ |
| Bootstrap | 5.3 |
| DomPDF | 3.x |

---

## Instalasi

### Prasyarat
- XAMPP (Apache + MySQL + PHP 8.2)
- Composer
- Node.js & npm (opsional)

### Langkah Instalasi

1. Clone/copy project ke folder `C:\xampp\htdocs\si-surat`

2. Install dependencies:
```bash
composer install
```

3. Copy file environment:
```bash
cp .env.example .env
php artisan key:generate
```

4. Buat database MySQL:
```sql
CREATE DATABASE si_surat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

5. Konfigurasi `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=si_surat
DB_USERNAME=root
DB_PASSWORD=
```

6. Jalankan migration & seeder:
```bash
php artisan migrate:fresh --seed
php artisan db:seed --class=SuratTemplateSeeder
```

7. Buat storage link:
```bash
php artisan storage:link
```

8. Akses aplikasi:
```
http://localhost/si-surat/public
```

---

## Akun Login Default

| Role | Email | Password | Hak Akses |
|------|-------|----------|-----------|
| **Admin** | `admin@sisurat.desa` | `admin123` | Semua fitur (dashboard, buat surat, input surat masuk, kelola pengguna, kelola kategori, pengaturan surat, template surat) |
| **Kepala Desa** | `kepdes@sisurat.desa` | `kepdes123` | Dashboard, buat surat, lihat & terima surat masuk yang ditujukan ke dia |

> Admin bisa menambahkan user baru (misal Sekretaris Desa, Kaur, dll) lewat menu **Kelola Pengguna**.

---

## Hak Akses per Role

### Admin
- Melihat dashboard & statistik
- Membuat surat keluar
- Menginput surat masuk & mengirim/tag ke penerima
- Mengelola pengguna (tambah, edit, hapus)
- Mengelola kategori surat (tambah jenis surat baru)
- Mengatur kop surat (nama desa, alamat, logo, dll)
- Mengatur tanda tangan (nama kepala desa, NIP, jabatan)
- Mengedit template surat per kategori
- Cetak PDF surat
- Menghapus surat

### Kepala Desa
- Melihat dashboard & statistik
- Membuat surat keluar
- Melihat surat masuk yang ditujukan ke dia
- Menerima/membaca surat masuk (status otomatis berubah)
- Cetak PDF surat

### User (Sekdes, Kaur, dll)
- Melihat dashboard & statistik
- Membuat surat keluar
- Melihat surat masuk yang ditujukan ke dia
- Cetak PDF surat

> User biasa **tidak bisa**: menambah pengguna, mengelola kategori, mengatur template, menginput surat masuk, atau menghapus data.

---

## Kategori Surat (23 Jenis)

| No | Kode | Nama Kategori |
|----|------|---------------|
| 1 | SK-001 | Surat Kependudukan |
| 2 | SK-002 | Surat Keterangan Domisili |
| 3 | SK-003 | Surat Keterangan Tidak Mampu (SKTM) |
| 4 | SK-004 | Surat Keterangan Usaha |
| 5 | SK-005 | Surat Pengantar KTP |
| 6 | SK-006 | Surat Pengantar KK |
| 7 | SK-007 | Surat Keterangan Belum Menikah |
| 8 | SK-008 | Surat Keterangan Kelahiran |
| 9 | SK-009 | Surat Keterangan Kematian |
| 10 | SK-010 | Surat Pindah Domisili |
| 11 | SK-011 | Surat Pengantar Nikah |
| 12 | SK-012 | Surat Umum Desa |
| 13 | SK-013 | Surat Pengantar RT/RW |
| 14 | SK-014 | Surat Izin Keramaian |
| 15 | SK-015 | Surat Keterangan Kehilangan |
| 16 | SK-016 | Surat Keterangan Ahli Waris |
| 17 | SK-017 | Surat Permohonan Bantuan |
| 18 | SK-018 | Surat Rekomendasi |
| 19 | SK-019 | Surat untuk Bantuan & Sosial |
| 20 | SK-020 | Surat Keterangan Penghasilan |
| 21 | SK-021 | Surat Validasi Bantuan Sosial |
| 22 | SK-022 | Surat Balasan Kampus/KKN |
| 23 | SK-099 | Surat Lainnya |

> Admin bisa menambah kategori baru lewat menu **Kategori Surat**.

---

## Format Nomor Surat

```
001/SK-002/V/2026
```

- `001` = Nomor urut per kategori per tahun (auto-generate)
- `SK-002` = Kode kategori surat
- `V` = Bulan dalam angka Romawi
- `2026` = Tahun

---

## Struktur Menu

### Semua User
- Dashboard
- Surat Keluar (buat & lihat)
- Surat Masuk (lihat yang ditujukan ke user)

### Admin Only
- Pengaturan Surat (kop & tanda tangan)
- Template Surat (edit body per kategori)
- Kategori Surat (tambah/edit jenis surat)
- Kelola Pengguna (tambah/edit/hapus user)

---

## Cetak PDF

Setiap surat bisa dicetak ke PDF dengan format resmi:
- Kop surat lengkap (logo, nama kabupaten, kecamatan, desa, alamat)
- Body surat sesuai template kategori
- Tanda tangan kepala desa dengan NIP

Tombol cetak tersedia di:
- Daftar surat (ikon PDF merah)
- Detail surat (tombol "Cetak PDF")
- Edit surat (tombol "Cetak PDF")

---

## Template Surat

Template menggunakan variabel yang otomatis diganti saat cetak:

| Variabel | Keterangan |
|----------|------------|
| `{nama_pemohon}` | Nama lengkap pemohon |
| `{nik_pemohon}` | NIK pemohon |
| `{alamat_pemohon}` | Alamat pemohon |
| `{perihal}` | Perihal surat |
| `{isi_surat}` | Isi/keterangan surat |
| `{nomor_surat}` | Nomor surat otomatis |
| `{tanggal_surat}` | Tanggal surat (format Indonesia) |
| `{nama_desa}` | Nama desa dari pengaturan |
| `{nama_kepala_desa}` | Nama kepala desa |
| `{nip_kepala_desa}` | NIP kepala desa |
| `{jabatan_ttd}` | Jabatan penandatangan |

---

## Lisensi

Proyek ini dibuat untuk keperluan internal desa.
