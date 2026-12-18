# SplitBill

SplitBill adalah aplikasi web untuk membagi tagihan makanan, minuman, atau pengeluaran bersama secara otomatis dan adil. Pengguna dapat menentukan siapa saja yang menikmati setiap item, lalu sistem menghitung bagian tiap anggota termasuk pajak dan biaya layanan secara proporsional.

Tagline: **Split the bill, not the friendship.**

Repository GitHub: https://github.com/mybegiaant/splitbill

---

## 1. Fitur Utama

- Membuat sesi pembagian tagihan tanpa login atau registrasi.
- Menambah, menghapus, dan mengatur nama anggota.
- Menambah item pesanan (nama, harga, kuantitas).
- Menentukan anggota yang ikut mengonsumsi setiap item.
- Input pajak dan biaya layanan dalam persen (opsional).
- Perhitungan otomatis per anggota, termasuk rincian item.
- Pajak dan biaya layanan dibagi proporsional berdasarkan subtotal tiap anggota.
- Tombol **Salin Hasil** untuk dibagikan ke WhatsApp atau aplikasi lain.
- Kode sesi unik sehingga hasil dapat dibuka kembali.
- Responsif untuk desktop dan mobile.
- Data contoh siap pakai untuk pengujian.

---

## 2. Teknologi

- Backend: **PHP 8+ (native)**
- Database: **MySQL 8 / MariaDB** dengan **PDO** dan **prepared statements**
- Frontend: **HTML, CSS, JavaScript vanilla, Bootstrap 5**
- Font: **Plus Jakarta Sans**
- Ikon: **Bootstrap Icons**

---

## 3. Struktur Folder

```
splitbill/
├── index.php                    # Landing page + preview perhitungan
├── split.php                    # Form input anggota, item, pajak & layanan
├── process.php                  # Validasi & simpan sesi ke database
├── result.php                   # Halaman hasil pembagian tagihan
├── config.php                   # Konfigurasi koneksi database
├── assets/
│   ├── css/
│   │   └── style.css            # Seluruh styling aplikasi
│   └── js/
│       ├── split.js             # Logika form dinamis + ringkasan live
│       └── result.js            # Tombol salin hasil & kode sesi
├── includes/
│   ├── db.php                   # Koneksi PDO
│   ├── functions.php            # Helper format, validasi, algoritma pembagian
│   ├── bill_repository.php      # Query database (repository)
│   ├── header.php               # Layout header
│   └── footer.php               # Layout footer
├── database/
│   └── splitbill.sql            # Skema database + data contoh DEMO1234
├── docs/
│   ├── PROMPT_HISTORY.md        # Riwayat prompt pengembangan awal
│   ├── BVA_Skenario_Uji.md      # Perancangan kasus uji BVA
│   ├── Hasil_Eksekusi_BVA.md    # Hasil aktual eksekusi
│   ├── Laporan_UTS.html         # Sumber laporan UTS
│   ├── Laporan_UTS.pdf          # Laporan UTS
│   ├── Lampiran_Chat_LLM.md     # Lampiran sesi lanjutan pengujian BVA
│   └── bukti/                   # Screenshot dan hasil eksekusi JSON
├── tests/
│   ├── bva_ui_test.js           # Automasi pengujian melalui antarmuka
│   ├── generate_report_pdf.js   # Konversi laporan HTML ke PDF
│   └── package.json
└── README.md
```

File `Screenshot UI SplitBill.docx` berisi dokumentasi screenshot tampilan antarmuka aplikasi dari sesi pengembangan awal. File tersebut dapat dibuka dengan Microsoft Word atau LibreOffice Writer.

---

## 4. Cara Instalasi

### Opsi A - Laragon (Windows)

1. Pastikan **Apache/Nginx** dan **MySQL** Laragon sudah berjalan.
2. Salin seluruh folder proyek ke `C:\laragon\www\splitbill`.
3. Buka **phpMyAdmin** atau terminal, lalu impor database:

   ```bash
   mysql -u root -p < database/splitbill.sql
   ```

   Atau melalui phpMyAdmin: **Import** > pilih `database/splitbill.sql` > **Go**.
4. Sesuaikan koneksi bila perlu di `config.php` (default: host `127.0.0.1`, port `3306`, user `root`, tanpa password, database `splitbill`).
5. Buka `http://localhost/splitbill/`.

### Opsi B - XAMPP

1. Salin folder proyek ke `C:\xampp\htdocs\splitbill`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Impor `database/splitbill.sql` melalui phpMyAdmin.
4. Buka `http://localhost/splitbill/`.

### Opsi C - PHP Built-in Server

```bash
cd splitbill
php -S localhost:8000
```

Lalu buka `http://localhost:8000`. Pastikan MySQL berjalan dan database sudah diimpor.

### Konfigurasi via Environment Variable (opsional)

`config.php` juga membaca environment variable berikut:

| Variable | Default |
| --- | --- |
| `SPLITBILL_DB_HOST` | `127.0.0.1` |
| `SPLITBILL_DB_PORT` | `3306` |
| `SPLITBILL_DB_NAME` | `splitbill` |
| `SPLITBILL_DB_USER` | `root` |
| `SPLITBILL_DB_PASS` | *(kosong)* |

Contoh:

```bash
SPLITBILL_DB_USER=splitbill_user SPLITBILL_DB_PASS=rahasia php -S localhost:8000
```

---

## 5. Data Contoh

File `database/splitbill.sql` sudah menyertakan satu sesi siap pakai:

- **Kode sesi:** `DEMO1234`
- **Anggota:** Andi, Budi, Citra, Dewi
- **Item:** Nasi Goreng Spesial, Mie Ayam Bakso, Es Teh Manis, Ayam Bakar Madu
- **Pajak:** 10%, **Biaya layanan:** 5%

Buka langsung: `http://localhost/splitbill/result.php?code=DEMO1234`

Selain itu, tombol **Muat Data Contoh** di halaman `split.php` mengisi form dengan data yang sama secara dinamis (tanpa perlu database) untuk memudahkan pengujian.

Contoh perhitungan sesi demo:

| Anggota | Subtotal | Pajak | Layanan | Total |
| --- | ---: | ---: | ---: | ---: |
| Andi | Rp 41.500 | Rp 4.150 | Rp 2.075 | Rp 47.725 |
| Budi | Rp 24.000 | Rp 2.400 | Rp 1.200 | Rp 27.600 |
| Citra | Rp 53.500 | Rp 5.350 | Rp 2.675 | Rp 61.525 |
| Dewi | Rp 36.000 | Rp 3.600 | Rp 1.800 | Rp 41.400 |
| **Total** | **Rp 155.000** | **Rp 15.500** | **Rp 7.750** | **Rp 178.250** |

---

## 6. Alur Penggunaan

1. Dari landing page, klik **Mulai Hitung**.
2. **Langkah 1 - Anggota:** ketik nama lalu klik **Tambah** (atau tekan Enter). Ulangi untuk semua anggota.
3. **Langkah 2 - Item pesanan:** klik **Tambah Item**, isi nama, harga, jumlah, lalu centang anggota yang ikut menikmati item tersebut. Item yang dikonsumsi beberapa orang akan dibagi rata di antara mereka.
4. **Langkah 3 - Pajak & biaya layanan:** isi persentase (mis. pajak 10%, layanan 5%) atau gunakan tombol preset. Boleh dikosongkan.
5. Klik **Hitung Tagihan**. Sistem memvalidasi input, menyimpan sesi, lalu menampilkan halaman hasil.
6. Di halaman hasil:
   - Lihat total tagihan dan ringkasan subtotal, pajak, serta layanan.
   - Buka **Lihat rincian** pada kartu tiap anggota untuk melihat item yang dibayar.
   - Klik **Salin Hasil** untuk menyalin rincian ke clipboard, lalu tempel di WhatsApp.
   - Gunakan **Hitung Ulang** untuk mengubah data, atau simpan **kode sesi** agar hasil bisa dibuka kembali.
7. Tanpa database pun form tetap bisa dipakai untuk mencoba; penyimpanan sesi memerlukan MySQL yang aktif.

---

## 7. Cara Perhitungan & Pembulatan

Semua nominal dihitung dalam **rupiah bulat (integer)** agar tidak ada selisih.

1. **Subtotal item** = harga x kuantitas.
2. **Bagian item per anggota** = subtotal item dibagi rata ke semua anggota yang dipilih. Jika hasil bagi tidak bulat, sisa 1 rupiah dibagikan berurutan ke anggota terdepan sesuai urutan input.
3. **Pajak** = `round(subtotal keseluruhan x persen pajak / 100)`.
4. **Biaya layanan** = `round(subtotal keseluruhan x persen layanan / 100)`.
5. **Pajak & layanan per anggota** dibagi proporsional memakai metode **largest remainder** berdasarkan subtotal masing-masing anggota.
6. **Total per anggota** = subtotal + bagian pajak + bagian layanan.

Dengan metode ini, **jumlah pembayaran semua anggota selalu sama persis dengan total tagihan** (tidak ada rupiah yang hilang atau berlebih). Jika ekstensi `bcmath` tersedia, perhitungan proporsi memakai operasi presisi tinggi.

---

## 8. Validasi

- Minimal 1 anggota dan 1 item.
- Nama anggota maksimal 60 karakter, nama item maksimal 100 karakter.
- Harga harus lebih dari 0 dan maksimal Rp 999.999.999.
- Kuantitas minimal 1 dan maksimal 9999 (validasi ditampilkan di formulir dan diperiksa ulang di server).
- Setiap item wajib memiliki minimal 1 anggota.
- Pajak dan biaya layanan harus 0-100 persen.
- Maksimal 100 anggota dan 200 item per sesi.
- Form memakai token CSRF dan seluruh query database memakai PDO prepared statements.

---

## 9. Catatan Keamanan

- Tidak ada login/registrasi sesuai kebutuhan aplikasi.
- Output HTML di-escape dengan `htmlspecialchars`.
- Query database memakai prepared statements (anti SQL injection).
- Token CSRF melindungi form dari pengiriman lintas situs.
- Kode sesi dibuat acak dan unik (8 karakter) sehingga tidak mudah ditebak.

---

## 10. Troubleshooting

| Masalah | Solusi |
| --- | --- |
| "Database belum siap" | Pastikan MySQL berjalan dan `database/splitbill.sql` sudah diimpor. |
| Tidak bisa konek database | Periksa host, port, user, dan password di `config.php`. |
| Halaman tanpa styling | Pastikan folder `assets/css/style.css` ikut tersalin dan Bootstrap CDN dapat diakses. |
| Tombol salin tidak berfungsi di browser lama | Aplikasi otomatis memakai fallback `document.execCommand('copy')`; jika tetap gagal, teks hasil ditampilkan untuk disalin manual. |

---

## 11. Pengujian Boundary Value Analysis (BVA)

Dokumentasi lengkap tersedia di:

- `docs/BVA_Skenario_Uji.md` — aturan batas dan ekspektasi sebelum eksekusi.
- `docs/Hasil_Eksekusi_BVA.md` — hasil aktual, status PASS/FAIL, dan kode sesi.
- `docs/Laporan_UTS.pdf` — laporan UTS dalam bahasa Indonesia.
- `docs/Lampiran_Chat_LLM.md` — lampiran sesi chat LLM.
- `docs/bukti/` — screenshot setiap kasus uji dan data eksekusi JSON.

Aturan yang diuji adalah batas atas **jumlah item per baris**, yaitu 9999. Tiga nilai yang diuji adalah 9998, 9999, dan 10000. Seluruh input lain disamakan: anggota Andi/Budi/Citra, item `Kopi Susu`, harga Rp 10.000, ketiga anggota ikut mengonsumsi, pajak 0%, dan biaya layanan 0%.

### Menjalankan ulang pengujian antarmuka

Pastikan Apache, MySQL, dan database `splitbill` sudah berjalan, lalu:

```bash
cd tests
npm install
npm run test:bva
```

Skrip `tests/bva_ui_test.js` membuka browser Chrome melalui Playwright, mengisi formulir seperti pengguna, mengklik tombol **Hitung Tagihan**, menyimpan screenshot ke `docs/bukti/`, dan menulis `docs/bukti/hasil_eksekusi.json`. Jika Chrome berada di lokasi lain, tetapkan variabel lingkungan `CHROME_PATH`.

Untuk membuat ulang PDF dari sumber HTML-nya:

```bash
cd tests
node generate_report_pdf.js
```

---

## 12. Pengujian White Box (Basis Path Testing) - UAS

Dokumentasi pengujian white box tersedia di:
- `docs/whitebox/Laporan_UAS_WhiteBox_SplitBill.pdf` - laporan UAS (BAB 1-4).
- `docs/whitebox/cfg_compute_split.svg` - diagram Control Flow Graph (CFG).
- `docs/whitebox/hasil_eksekusi_whitebox.json` - hasil eksekusi test case (JSON).
- `docs/whitebox/bukti_eksekusi.pdf` / `.html` / `bukti_eksekusi_output.txt` - bukti eksekusi.
- `docs/whitebox/Lampiran_Sesi_Chat_LLM.pdf` - lampiran sesi chat LLM (kronologis).
- `tests/whitebox_basis_path_test.php` - skrip pengujian basis path.

Fungsi diuji: `compute_split()` (`includes/functions.php` baris 146-242).
Ringkasan: V(G)=E-N+2P=23-18+2=7 (validasi D+1=6+1=7), 7 jalur independen (P1-P7), 7 test case PASS, 0 FAIL, 0 cacat.

Jalankan ulang:
```bash
php tests/whitebox_basis_path_test.php
```
