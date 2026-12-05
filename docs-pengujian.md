# Rencana Pengujian CRN HRMS
| ID | Skenario | Hasil yang diharapkan |
|---|---|---|
| TC-01 | Login valid | Masuk ke dashboard sesuai role |
| TC-02 | Password salah | Pesan kesalahan tampil |
| TC-03 | Admin membuka Data Karyawan | Daftar dan aksi CRUD tersedia |
| TC-04 | Admin menambah/mengubah/menghapus data | Perubahan tersimpan sesuai tindakan |
| TC-05 | Manajer membuka Data Karyawan | Data tampil read-only |
| TC-06 | Manajer mengirim POST perubahan | Server menolak karena role |
| TC-07 | Direktur membuka dashboard | Ringkasan SDM tampil |
| TC-08 | Direktur membuka halaman karyawan | Akses ditolak |
| TC-09 | Admin mengelola master data | Master dapat dikelola |
| TC-10 | Admin membuat akun | Akun baru dapat login sesuai role |
| TC-11 | Pencarian/filter | Data sesuai kriteria tampil |
| TC-12 | Cetak laporan | Dialog print browser tampil |

Tabel ini merupakan rencana pengujian; hasil aktual harus dicatat setelah aplikasi diuji di XAMPP.
