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

## Screenshot

| Halaman Data Siswa | Halaman Entry Siswa |
|:---:|:---:|
| <img src="screenshots/1_data_siswa.png" width="260"> | <img src="screenshots/2_entry_siswa.png" width="260"> |

| Form Entry Terisi | Hasil Penambahan Data |
|:---:|:---:|
| <img src="screenshots/3_entry_terisi.png" width="260"> | <img src="screenshots/4_hasil_tambah.png" width="260"> |

Setelah menekan **Submit**, data **Eka – Gunungkidul – 081355554444** tersimpan ke database dan langsung muncul di halaman Data Siswa.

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
