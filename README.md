# Farmanime - Web Katalog & Streaming Anime

## 📌 Deskripsi Singkat Aplikasi
Farmanime adalah sebuah platform manajemen katalog dan *streaming* anime berbasis web. Aplikasi ini memungkinkan pengguna (User) untuk melihat koleksi anime beserta genrenya, sementara Administrator (Admin) memiliki hak akses penuh untuk mengelola (CRUD) data anime dan episode melalui *dashboard* khusus. Aplikasi ini juga dilengkapi dengan fitur cetak laporan PDF.

## 👨‍💻 Identitas Mahasiswa
- **Nama:** M. Ilham
- **NIM:** 230170158
- **Mata Kuliah:** Pemrograman Web Lanjut A8

---

## ⚙️ Cara Instalasi dan Menjalankan Aplikasi
1. *Clone repository* ini ke komputer lokal Anda.
2. Buka terminal di dalam folder project, lalu jalankan: `composer install`
3. Copy file .env.example menjadi .env
4. Buka file .env dan sesuaikan DB_DATABASE, DB_USERNAME, dan DB_PASSWORD sesuai dengan database lokal Anda.
5. Hasilkan key aplikasi: `php artisan key:generate`
6. Buat database kosong di MySQL (misal: `db_anime`), lalu jalankan perintah migrasi dan seeder: `php artisan migrate --seed` (Atau *import* manual file `uas_web_anime.sql` yang telah dilampirkan).
7. Tautkan folder penyimpanan gambar: `php artisan storage:link`
8. Jalankan server lokal: `php artisan serve` dan `npm run dev`

## 🔑 Akun Demo
Untuk keperluan pengujian aplikasi, silakan gunakan kredensial berikut:

**Akun Administrator:**
- Email: admin@farmanime.com
- Password: 000999pp

**Akun User Biasa:**
- Email: test@gmail.com
- Password: 12345678

*(Catatan: Aplikasi ini menggunakan verifikasi email aktif (MAIL_MAILER=log). Jika mendaftarkan akun baru, link verifikasi dapat dilihat pada file `storage/logs/laravel.log`), atau jika mengikuti pengujian sebelumnya, bisa menggunakan mailtrap.io untuk mengambil kode verifikasi*


Jika mendaftarkan akun baru , cara memverifikasinya menggunakan log adalah:
1. Lakukan registrasi akun seperti biasa di halaman Register.
2. Buka folder project, lalu buka file `storage/logs/laravel.log`.
3. Di bagian paling bawah file tersebut, akan ada teks email yang berisi URL verifikasi.
4. Copy URL verifikasi tersebut (mulai dari http://localhost:8000/verify-email/...) dan paste di browser.
5. Akun berhasil diverifikasi dan siap digunakan.
---

## 📸 Dokumentasi Fitur Aplikasi

### 1. Halaman Login/Autentikasi
<img width="1911" height="1043" alt="halaman_login" src="https://github.com/user-attachments/assets/238e87fc-078e-4b59-8041-0e3d4e68ade9" />

### 2. Verifikasi Email
1. Sistem mengirim link verifikasi
<img width="1605" height="1014" alt="verify" src="https://github.com/user-attachments/assets/906f2a02-72dd-4819-860a-e96e45878ae4" />
2. Mengambil Link Verifikasi dari Mailtrap.io
<img width="1898" height="1057" alt="ambil verif" src="https://github.com/user-attachments/assets/7d0c3574-b00d-49c2-8416-dad196c23217" />

### 3. Dashboard Admin
Pada halaman ini admin bisa melakukan penambahan anime melalui tombol tambah anime, melihat daftar dengan tombol daftar anime dan ekspor laporan berformat pdf dengan tombol ekspor pdf serta dapat melihat jumlah anime dan user yang telah bertambah.
<img width="1477" height="1034" alt="dashboard admin" src="https://github.com/user-attachments/assets/104c108b-9f3e-410f-a9ff-63eccad7de49" />

### 4. CRUD Data Anime
1. Fitur tambah anime
<img width="1580" height="1040" alt="tambah anime" src="https://github.com/user-attachments/assets/2fbdecda-646c-40c0-946f-82c2f17d97bf" />
2. Fitur kelola daftar anime yang sudah ditambahkan, mulai dari mengedit, menambah episode dan menghapus anime.
<img width="1525" height="1057" alt="Crud daftar anime" src="https://github.com/user-attachments/assets/a5f6bc4b-2d2e-4181-bfc3-884b410c1823" />
3. Fitur tambah episode

<img width="1616" height="994" alt="tambah episode" src="https://github.com/user-attachments/assets/ed9d8551-c82d-43f7-a9ad-4bb98314810a" />



### 5. Pengujian REST API (Postman)
<img width="1918" height="1146" alt="rest api" src="https://github.com/user-attachments/assets/475499b7-a2fa-4f37-b4d7-94a43ce83f0f" />

### 6. Pemisahan Hak Akses (Admin vs User)
Jika Admin melakukan login, maka admin akan diarahkan langsung ke halaman dashboard.
Sedangkan user akan langsung diarahkan ke halaman utama berisi katalog anime.

-Halaman dashboard
<img width="1477" height="1034" alt="dashboard admin" src="https://github.com/user-attachments/assets/d63aab72-1816-4f18-9ec7-c89917825569" />

-Halaman katalog
<img width="1899" height="1052" alt="halaman user" src="https://github.com/user-attachments/assets/e25fae46-75e8-4608-9f0a-1971ed214617" />

Pemisahan Hak Akses (Admin vs User)
-Admin: Memiliki hak akses penuh untuk melakukan manajemen data (Create, Update, Delete) yang ditandai dengan munculnya tombol aksi pada daftar anime.
-User: Hanya memiliki hak akses untuk melihat (read) daftar anime dan melakukan streaming. Tombol manajemen data disembunyikan secara otomatis oleh sistem (menggunakan middleware is_admin di Laravel).

### 7. Tampilan Responsive (Mobile & Desktop)
Tampilan Desktop:
-Katalog
<img width="1899" height="1052" alt="halaman user" src="https://github.com/user-attachments/assets/8a57ab88-f7aa-48ad-bb2c-0989a7bb4a8e" />

-Isi card anime
<img width="1526" height="1056" alt="halaman sinopsis" src="https://github.com/user-attachments/assets/19f09e6b-6f3b-45b4-bed6-ac9d38f46f25" />


Tampilan Ponsel (via inspect):
-Katalog
<img width="1000" height="1812" alt="127 0 0 1_8000_home" src="https://github.com/user-attachments/assets/49a21e58-e013-40b6-8c43-d3d9ba8d8ac8" />

-isi card anime
<img width="1000" height="1812" alt="127 0 0 1_8000_anime_1" src="https://github.com/user-attachments/assets/4a96ee90-979e-4259-90dd-fb240d8bd244" />


### 8. Hasil Export PDF

<img width="845" height="688" alt="pdf laporan" src="https://github.com/user-attachments/assets/75715cba-9db4-42fd-9096-906da56fb692" />
