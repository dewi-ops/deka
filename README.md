# CRN HRMS — PT Cita Rasa Nusantara
Prototype HRMS berbasis PHP Native + MySQL untuk pengelolaan database karyawan.

## Instalasi XAMPP
1. Ekstrak folder `crn_hrms` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Import `database/crn_hrms.sql`.
5. Periksa `config/database.php`. Default XAMPP: host 127.0.0.1, user root, password kosong.
6. Jalankan `http://localhost/crn_hrms/setup.php` satu kali untuk membuat akun demo.
7. Login melalui `http://localhost/crn_hrms/login.php`.
8. Hapus `setup.php` setelah setup selesai.

## Akun demo
- Admin HR: `adminhr` / `admin123`
- Manajer: `manajer` / `manager123`
- Direktur: `direktur` / `director123`

Ganti password demo sebelum penggunaan lebih lanjut.

## Hak akses
- Admin HR: CRUD karyawan dan master departemen, jabatan, status kerja; laporan; manajemen pengguna.
- Manajer: melihat seluruh data karyawan dan laporan (read-only).
- Direktur: dashboard ringkasan SDM saja.

## Fitur
Login/session, dashboard, CRUD data karyawan, master data, pencarian/filter, laporan dan print, manajemen akun, role checks, password hashing, CSRF token.

## Data simulasi
85 karyawan pada sembilan departemen: Direksi (1), Manajemen Operasional (3), HR & General Affairs (4), Keuangan (4), Marketing (6), Operasional Restoran (32), Produksi / Kitchen (22), Pengadaan & Gudang (8), Quality Control (5). Seluruh identitas merupakan data fiktif.

## Batasan
Absensi, cuti, payroll, penilaian kinerja, dan pelatihan belum termasuk versi pertama.
Bootstrap dan Google Fonts dimuat dari CDN, sehingga tampilan optimal memerlukan internet. Logika aplikasi dan database berjalan lokal.

## Catatan keamanan
Aplikasi ini untuk prototype lokal. Sebelum deployment publik, perlu HTTPS, pembatasan percobaan login, audit log, backup, konfigurasi cookie/session aman, validasi lebih lengkap, dan penguatan hak akses.
