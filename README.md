# SplitBill

SplitBill adalah aplikasi web untuk membagi tagihan makanan, minuman, atau pengeluaran bersama secara otomatis dan adil. Pengguna dapat menentukan siapa saja yang menikmati setiap item, lalu sistem menghitung bagian tiap anggota termasuk pajak dan biaya layanan secara proporsional.

Tagline: **Split the bill, not the friendship.**

**Repositori GitHub:** https://github.com/mybegiaant/splitbill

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
│   └── PROMPT_HISTORY.md        # Riwayat prompt & bukti penggunaan LLM
├── Screenshot UI SplitBill.docx # Dokumentasi screenshot antarmuka (Word)
├── .gitignore                   # Pengecualian file lokal/sensitif
└── README.md
```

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
- Kuantitas minimal 1 dan maksimal 9999.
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

## 11. Dokumentasi Pendukung

Selain source code, folder proyek ini menyertakan beberapa file pendukung untuk kebutuhan pengujian, dokumentasi, dan asesmen:

| File / Folder | Fungsi |
| --- | --- |
| `docs/PROMPT_HISTORY.md` | Mendokumentasikan seluruh riwayat prompt pengembangan aplikasi, tujuan tiap prompt, dan ringkasan hasilnya. Digunakan sebagai bukti penggunaan LLM. |
| `Screenshot UI SplitBill.docx` | Dokumen Word berisi screenshot tampilan antarmuka aplikasi (landing page desktop, form pembagian tagihan, halaman hasil, dan landing page mobile). |
| `database/splitbill.sql` | Skema database MySQL sekaligus data contoh sesi `DEMO1234` yang siap diimpor. |
| `README.md` | Panduan instalasi, struktur proyek, alur penggunaan, penjelasan perhitungan, dan troubleshooting. |
| `.gitignore` | Mencegah file lokal/sensitif (mis. `.env`, `config.local.php`, log) ikut masuk ke repository. |

### Tentang file Screenshot UI SplitBill.docx

File **Screenshot UI SplitBill.docx** berada langsung di folder utama proyek (selevel `README.md`). File ini berisi dokumentasi visual antarmuka SplitBill yang diambil dari aplikasi yang berjalan, meliputi:

1. Landing page versi desktop.
2. Halaman pembagian tagihan dengan data contoh.
3. Halaman hasil pembagian tagihan beserta rincian anggota.
4. Landing page versi mobile (tampilan responsif).

**Cara membuka file:**

- **Microsoft Word:** klik dua kali file, atau buka Word lalu pilih **File > Open > Screenshot UI SplitBill.docx**.
- **LibreOffice Writer:** klik kanan file > **Open with** > LibreOffice Writer.
- **Google Docs:** unggah file ke Google Drive, lalu buka dengan Google Docs (format dan gambar tetap dapat dilihat).
- **GitHub:** buka repository, klik file `Screenshot UI SplitBill.docx`, lalu gunakan tombol **Download** untuk mengunduh dan membukanya di pengolah kata.

Tidak diperlukan aplikasi tambahan selain pengolah kata untuk membaca dokumen ini.

### Catatan keamanan konfigurasi

- `config.php` hanya berisi nilai default untuk pengembangan lokal (host `127.0.0.1`, user `root`, tanpa password) dan **tidak menyimpan kredensial produksi**.
- Kredensial nyata sebaiknya diberikan melalui environment variable (`SPLITBILL_DB_*`) atau file lokal yang tidak di-commit.
- File `.env`, `config.local.php`, dan file log sudah dikecualikan melalui `.gitignore`.
- Sebelum publikasi, seluruh source code diperiksa untuk memastikan tidak ada password, token, API key, atau kredensial sensitif yang ikut diunggah.
