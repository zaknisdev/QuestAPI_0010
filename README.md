# QuestAPI_0010

Aplikasi Android (Jetpack Compose) untuk menampilkan dan menambah **data siswa** melalui REST API sederhana berbasis **PHP + MySQL (XAMPP)**. Aplikasi memakai **Retrofit** dan **kotlinx.serialization** untuk komunikasi dengan server.

## Fitur

- Menampilkan daftar siswa dari database (`GET bacaTeman.php`)
- Menambah data siswa baru melalui form Entry (`POST insertTM.php`)
- Melihat detail satu siswa dengan menekan item di daftar (`GET baca1teman.php?id=`)
- Mengubah data siswa dari halaman Detail (`PUT editTM.php?id=`)
- Menghapus data siswa dengan dialog konfirmasi (`DELETE deleteTM.php?id=`)
- Status loading dan error saat memuat data
- Navigasi Home → Entry / Detail → Edit dengan Navigation Compose (argumen `idSiswa`)

## Screenshot & Hasil Pengujian

Pengujian dilakukan pada emulator Pixel 8a dengan data uji **Fajar** yang ditambah, diedit, lalu dihapus, sehingga 5 data awal tetap utuh.

### 1. Baca Data (Read)

| Halaman Data Siswa | Detail Siswa |
|:---:|:---:|
| <img src="screenshots/01_home_baca.png" width="230"> | <img src="screenshots/05_detail.png" width="230"> |

Halaman utama menampilkan seluruh data dari `bacateman.php`. Item yang ditekan membuka halaman **Detail Siswa** yang mengambil satu data lewat `baca1teman.php?id=`.

### 2. Tambah Data (Create)

| Form Entry Kosong | Form Entry Terisi | Hasil Tambah |
|:---:|:---:|:---:|
| <img src="screenshots/02_entry_kosong.png" width="230"> | <img src="screenshots/03_entry_terisi.png" width="230"> | <img src="screenshots/04_hasil_tambah.png" width="230"> |

Tombol **Submit** baru aktif setelah semua kolom terisi. Data **Fajar – Sleman – 081277778888** tersimpan (`POST insertTM.php`) dan langsung muncul di daftar.

### 3. Edit Data (Update)

| Form Edit (data lama) | Form Edit Diubah | Hasil Edit | Detail Setelah Edit |
|:---:|:---:|:---:|:---:|
| <img src="screenshots/06_edit_awal.png" width="230"> | <img src="screenshots/07_edit_diubah.png" width="230"> | <img src="screenshots/08_hasil_edit.png" width="230"> | <img src="screenshots/09_detail_setelah_edit.png" width="230"> |

Tombol pensil di halaman Detail membuka form Edit yang sudah terisi data lama. Data diubah menjadi **Fajar Nugroho – Bantul – 081299990000** (`PUT editTM.php?id=6`), lalu perubahan tampil di daftar dan di detail.

### 4. Hapus Data (Delete)

| Dialog Konfirmasi | Hasil Hapus |
|:---:|:---:|
| <img src="screenshots/10_konfirmasi_hapus.png" width="230"> | <img src="screenshots/11_hasil_hapus.png" width="230"> |

Tombol **Hapus** memunculkan dialog konfirmasi. Setelah memilih **Ya**, data terhapus (`DELETE deleteTM.php?id=6`) dan hilang dari daftar.

### Ringkasan Hasil Tes

| Fitur | Request API | Status HTTP | Log Aplikasi | Hasil |
|---|---|:---:|---|:---:|
| Baca semua data | `GET bacateman.php` | 200 | – | ✅ |
| Baca satu data | `GET baca1teman.php?id=6` | 200 | – | ✅ |
| Tambah data | `POST insertTM.php` | 200 | `Sukses Tambah Data : OK` | ✅ |
| Edit data | `PUT editTM.php?id=6` | 200 | `Update Sukses : OK` | ✅ |
| Hapus data | `DELETE deleteTM.php?id=6` | 200 | `Sukses Hapus Data : OK` | ✅ |

## Struktur Project

```
app/src/main/java/com/example/pertemuan11/
├── apiservice/      ServiceApiSiswa.kt     (endpoint Retrofit)
├── modeldata/       DataSiswa.kt           (model data)
├── repositori/      ContainerApp.kt, RepositoryDataSiswa.kt
├── viewmodel/       Home/Entry/Detail/EditViewModel.kt, PenyediaViewModel.kt
├── uicontroller/    PetaNavigasi.kt, route/ (DestinasiNavigasi, Home, Entry, Detail, Edit)
├── view/            HalamanHome, HalamanEntry, HalamanDetail, HalamanEdit, SiswaTopAppBar
└── MainActivity.kt
php/
├── koneksi.php      koneksi ke database TIUMY
├── bacateman.php    menampilkan data teman (JSON)
├── insertTM.php     menambah data teman
├── baca1teman.php   membaca satu data teman berdasarkan id
├── editTM.php       mengubah data teman
├── deleteTM.php     menghapus data teman
└── tiumy.sql        struktur + data tabel teman
```

## Cara Menjalankan

1. **Database**: jalankan Apache dan MySQL di XAMPP, lalu import `php/tiumy.sql` lewat phpMyAdmin.
2. **API**: salin isi folder `php/` ke `C:\xampp\htdocs\umyTI\`.
   Sesuaikan `$port` di `koneksi.php` dengan port MySQL XAMPP kamu (di project ini `3307`).
3. **Cek API**: buka `http://localhost/umyTI/bacaTeman.php`, hasilnya harus berupa JSON.
4. **Emulator**: teruskan port ke laptop dengan adb reverse (diulang setiap emulator dinyalakan):
   ```
   adb reverse tcp:8080 tcp:80
   ```
   Base URL di `ContainerApp.kt` adalah `http://127.0.0.1:8080/umyTI/`.
   Jika emulator bisa mengakses host secara langsung, bisa juga memakai `http://10.0.2.2/umyTI/`.
5. Jalankan aplikasi dari Android Studio.

## Teknologi

- Kotlin, Jetpack Compose, Material 3
- Navigation Compose, ViewModel
- Retrofit + kotlinx.serialization converter
- PHP 8 + MySQL/MariaDB (XAMPP)
