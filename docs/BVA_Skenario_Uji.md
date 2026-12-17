# Dokumentasi Perancangan Kasus Uji BVA

**Aplikasi:** SplitBill  
**Penyusun:** Moh. Rahmansyah Tilolango (531424078, Kelas D)  
**Tanggal perancangan:** 17 Desember 2026  
**Status:** Disusun sebelum eksekusi pengujian

## 1. Fitur yang Diuji

Fitur **Item pesanan** pada formulir `split.php`, khususnya kolom **Jumlah** yang menentukan kuantitas setiap item tagihan.

## 2. Aturan Validasi

Kolom jumlah harus berupa bilangan bulat dalam rentang **1 sampai 9999**. Nilai 0 atau kurang ditolak, nilai lebih dari 9999 ditolak. Aturan ini diterapkan baik oleh validasi sisi klien (`assets/js/split.js`) maupun validasi sisi server (`process.php`).

Batas yang dipilih untuk BVA adalah **batas atas 9999**, karena batas tersebut tampil langsung pada antarmuka (`min="1" max="9999"`), mudah diubah satu per satu melalui browser, dan responsnya dapat diamati tanpa mengubah data lain.

## 3. Data Pengujian Tetap

Seluruh input berikut tidak diubah pada ketiga kasus uji:

| Input | Nilai tetap |
| --- | --- |
| Anggota | Andi, Budi, Citra |
| Nama item | Kopi Susu |
| Harga item | Rp 10.000 |
| Anggota yang mengonsumsi | Andi, Budi, Citra |
| Pajak | 0% |
| Biaya layanan | 0% |

Hanya nilai **Jumlah** yang diubah: 9998, 9999, dan 10000.

## 4. Kasus Uji dan Hasil yang Diharapkan

| ID | Kasus | Nilai input (Jumlah) | Hasil yang diharapkan |
| --- | --- | ---: | --- |
| TC-01 | Boundary - 1 | 9998 | Diterima. Aplikasi menampilkan halaman hasil dengan total tagihan Rp 99.980.000. Bagian Andi Rp 33.326.667, Budi Rp 33.326.667, Citra Rp 33.326.666. |
| TC-02 | Boundary | 9999 | Diterima. Aplikasi menampilkan halaman hasil dengan total tagihan Rp 99.990.000. Masing-masing anggota membayar Rp 33.330.000. |
| TC-03 | Boundary + 1 | 10000 | Ditolak. Aplikasi tetap berada di formulir, menampilkan pesan `Jumlah item "Kopi Susu" maksimal 9999.`, dan tidak menghasilkan halaman hasil/kode sesi baru. |

## 5. Prosedur Eksekusi

1. Buka `http://127.0.0.1/IPPL/split.php` pada browser.
2. Isi tiga anggota tetap: Andi, Budi, Citra.
3. Tambah satu item bernama `Kopi Susu` dengan harga `10000`.
4. Centang ketiga anggota pada bagian `Dibagi ke`.
5. Isi pajak dan biaya layanan dengan `0`.
6. Masukkan nilai jumlah sesuai TC-01, amati respons, lalu simpan bukti.
7. Ulangi langkah 1–6 untuk TC-02 dan TC-03 dengan hanya mengubah nilai jumlah.
8. Bandingkan hasil aktual dengan hasil yang diharapkan, lalu tentukan PASS atau FAIL.

## 6. Catatan Pembulatan

Perhitungan memakai rupiah bulat. Untuk TC-01, hasil pembagian 99.980.000 oleh 3 menghasilkan sisa 2 rupiah yang dibagikan berurutan kepada Andi dan Budi, sehingga jumlah ketiga bagian tetap sama dengan total tagihan.
