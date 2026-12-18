# Riwayat Prompt (Prompt History) — SplitBill

Dokumen ini mencatat seluruh prompt pengguna yang digunakan selama proses pengembangan aplikasi **SplitBill** menggunakan LLM. Dokumen ini disusun sebagai bukti penggunaan LLM untuk keperluan asesmen tugas.

- **Nama proyek:** SplitBill — aplikasi pembagi tagihan otomatis
- **Lingkungan pengembangan:** opencode CLI (Windows, PowerShell 5.1)
- **Model LLM:** `opencode/big-pickle`
- **Tanggal pengerjaan:** 13 Desember 2026
- **Jumlah prompt:** 2 (pengembangan awal + finalisasi)

---

## Prompt 1 — Pengembangan aplikasi SplitBill

- **Tahap:** Perancangan dan implementasi aplikasi utama
- **Tujuan penggunaan:** Meminta LLM membuat aplikasi web pembagi tagihan bernama SplitBill secara lengkap, mulai dari fitur automatic bill splitting, desain UI/UX, struktur halaman, teknologi PHP Native + MySQL + Bootstrap 5, hingga dokumentasi dan data contoh.
- **Prompt (verbatim):**

~~~text
Buat aplikasi web bernama **SplitBill**, yaitu aplikasi pembagi tagihan otomatis yang membantu sekelompok orang membagi biaya makanan, minuman, atau pengeluaran bersama secara adil dan praktis.

### 1. Latar Belakang Masalah
Dalam kegiatan sehari-hari, terutama ketika makan bersama teman atau melakukan kegiatan kelompok, sering terjadi kesulitan dalam membagi total tagihan. Perhitungan manual membutuhkan waktu dan berpotensi menimbulkan kesalahan, terutama jika setiap orang memesan menu yang berbeda.

Target pengguna aplikasi ini adalah mahasiswa, teman nongkrong, dan kelompok kecil yang ingin menghitung pembagian tagihan secara cepat tanpa harus melakukan perhitungan manual.

### 2. Fitur Utama
Buat satu fitur utama berupa **Automatic Bill Splitting** dengan alur berikut:

1. Pengguna dapat membuat sesi pembagian tagihan tanpa perlu login.
2. Pengguna dapat menambahkan nama anggota yang ikut dalam pembayaran.
3. Pengguna dapat memasukkan daftar menu atau barang, harga masing-masing, dan jumlahnya.
4. Setiap item dapat ditentukan siapa saja yang ikut mengonsumsinya.
5. Pengguna dapat memasukkan pajak dan biaya layanan (opsional).
6. Sistem secara otomatis menghitung total pembayaran setiap anggota berdasarkan item yang dipilih.
7. Tampilkan ringkasan pembayaran masing-masing anggota beserta rincian perhitungannya.

Tambahkan tombol untuk menyalin hasil pembagian tagihan agar mudah dibagikan melalui WhatsApp atau aplikasi lainnya.

### 3. Desain UI/UX
Gunakan desain modern, minimalis, clean, dan friendly.

Palet warna:
- Primary: Cream (#F5F0E6)
- Secondary: White (#FFFFFF)
- Accent: Soft Green (#8BAF8B)
- Dark Green: (#365C45)
- Text: Charcoal (#333333)

Typography:
- Gunakan font sans-serif seperti Inter, Plus Jakarta Sans, atau DM Sans.
- Gunakan hierarki tipografi yang jelas dan mudah dibaca.

Ketentuan desain:
- Background utama berwarna cream.
- Card dan container menggunakan warna putih.
- Tombol utama menggunakan soft green atau dark green.
- Gunakan rounded corners dengan radius yang konsisten.
- Berikan whitespace yang cukup.
- Gunakan ikon sederhana dan ilustrasi minimalis jika diperlukan.
- Hindari tampilan yang terlalu ramai atau terlalu banyak dekorasi.

### 4. Struktur Halaman
**A. Landing Page**
- Logo dan nama SplitBill.
- Headline: "Split the bill, not the friendship."
- Deskripsi singkat aplikasi.
- Tombol "Mulai Hitung".
- Preview sederhana hasil pembagian tagihan.

**B. Halaman Pembagian Tagihan**
- Form input nama anggota.
- Form input item, harga, kuantitas.
- Pemilihan anggota untuk setiap item.
- Input pajak dan biaya layanan.
- Tombol "Hitung Tagihan".

**C. Halaman Hasil**
- Total keseluruhan tagihan.
- Daftar anggota dan nominal yang harus dibayar.
- Rincian item setiap anggota.
- Pembagian pajak dan biaya layanan secara proporsional.
- Tombol "Salin Hasil" dan "Hitung Ulang".

### 5. Teknologi
- Backend: PHP Native.
- Database: MySQL.
- Frontend: HTML, CSS, JavaScript, dan Bootstrap 5.
- Gunakan struktur kode yang rapi dan mudah dipahami.
- Gunakan PDO dan prepared statements untuk interaksi database.

### 6. Ketentuan Fungsional
- Aplikasi harus bisa langsung dicoba tanpa login atau registrasi.
- Sediakan data contoh agar dosen dapat langsung mencoba fitur utama.
- Pastikan seluruh perhitungan dilakukan secara dinamis dan bukan sekadar tampilan statis.
- Validasi input harga, jumlah, dan anggota.
- Pastikan tidak terjadi kesalahan pembulatan dalam pembagian total tagihan.
- Buat aplikasi responsif untuk desktop maupun mobile.
- Implementasikan fitur utama secara nyata, bukan sekadar mockup UI.

### 7. Output
Hasilkan aplikasi yang benar-benar berfungsi dan dapat dijalankan menggunakan PHP dan MySQL.

Sertakan:
- Source code lengkap.
- Struktur folder proyek.
- File database SQL.
- README.md berisi cara instalasi dan menjalankan aplikasi.
- Data contoh untuk pengujian.
- Dokumentasi singkat mengenai alur penggunaan aplikasi.

Prioritaskan fungsionalitas pembagian tagihan otomatis. Jangan menambahkan fitur yang tidak diperlukan seperti login, registrasi, chat, atau sistem pembayaran online.
~~~

- **Ringkasan hasil:**
  - LLM memeriksa kondisi awal proyek, kemudian melengkapi seluruh bagian yang belum tersedia.
  - Dibuat/dilengkapi antarmuka landing page, halaman form pembagian tagihan, halaman hasil, proses validasi server-side, repository database, dan helper perhitungan.
  - Dibuat stylesheet lengkap sesuai palet cream/white/soft green/dark green, menggunakan font Plus Jakarta Sans, Bootstrap 5, dan Bootstrap Icons.
  - Dibuat skema database MySQL (`bill_sessions`, `members`, `items`, `item_members`) beserta data contoh sesi `DEMO1234`.
  - Dibuat tombol salin hasil dan salin kode sesi.
  - Perhitungan memakai rupiah bulat dan metode *largest remainder* agar total per anggota selalu pas dengan total tagihan.
  - README awal berisi instalasi, struktur folder, alur penggunaan, data contoh, penjelasan pembulatan, dan troubleshooting.
- **Verifikasi yang dilakukan:**
  - Seluruh file PHP lolos `php -l`.
  - Import database berhasil.
  - Uji alur end-to-end (input → simpan → halaman hasil) berhasil.
  - Hasil sesi demo tervalidasi: total Rp 178.250 dengan jumlah pembayaran anggota yang sama persis.
  - Uji 300 kasus acak pembulatan menghasilkan 0 kegagalan.
- **File utama yang dihasilkan:** `index.php`, `split.php`, `process.php`, `result.php`, `config.php`, `includes/*`, `assets/css/style.css`, `assets/js/split.js`, `assets/js/result.js`, `database/splitbill.sql`, `README.md`.

---

## Prompt 2 — Finalisasi proyek dan publikasi repository

- **Tahap:** Finalisasi dokumentasi, verifikasi keamanan, dan publikasi ke GitHub
- **Tujuan penggunaan:** Meminta LLM mendokumentasikan riwayat prompt, memperbarui README dengan struktur folder dan file Screenshot UI, memeriksa kredensial sensitif, membuat repository GitHub `splitbill`, melakukan commit dan push ke branch `main`, lalu memverifikasi hasil unggahan.
- **Prompt (verbatim):**

~~~text
Lakukan beberapa tugas finalisasi untuk proyek SplitBill yang sudah dibuat:

**1. Prompt History / Log History**
- Kumpulkan dan dokumentasikan seluruh riwayat prompt yang digunakan selama proses pengembangan aplikasi ini.
- Susun secara berurutan dari prompt pertama hingga prompt terakhir.
- Sertakan prompt, tujuan penggunaan, dan ringkasan hasil dari setiap prompt.
- Simpan dokumentasi tersebut dalam file yang mudah dibaca dan digunakan sebagai bukti penggunaan LLM untuk keperluan asesmen tugas.

**2. Update README.md**
Tambahkan bagian dokumentasi yang menjelaskan struktur folder proyek dan file pendukung yang tersedia.

Secara khusus, tambahkan pemberitahuan bahwa di dalam folder proyek terdapat file **Screenshot UI SplitBill.docx** yang berisi dokumentasi screenshot tampilan antarmuka aplikasi.

Pastikan README menjelaskan fungsi file tersebut dan cara membukanya.

**3. GitHub Repository**
- Periksa kembali seluruh source code dan struktur folder proyek.
- Pastikan file konfigurasi sensitif seperti password, token, dan kredensial database tidak ikut ter-push.
- Buat atau gunakan repository GitHub untuk proyek SplitBill.
- Jika repository belum tersedia, buat repository baru dengan nama `splitbill`.
- Tambahkan seluruh source code, README.md, file SQL database, dokumentasi prompt history, dan file Screenshot UI SplitBill.docx.
- Buat commit dengan pesan yang relevan.
- Push seluruh perubahan ke branch `main`.

**4. Final Verification**
Setelah push berhasil:
- Pastikan seluruh file sudah tersedia di GitHub.
- Pastikan README dapat dibaca dengan baik.
- Pastikan file dokumentasi dapat diakses dan diunduh.
- Berikan tautan langsung repository GitHub.
- Berikan ringkasan file yang berhasil diunggah.

Jangan mengklaim proses push berhasil sebelum benar-benar terverifikasi. Jika membutuhkan autentikasi atau izin GitHub, minta saya melakukan autentikasi terlebih dahulu.
~~~

- **Ringkasan hasil:**
  - Dibuat dokumen riwayat prompt ini (`docs/PROMPT_HISTORY.md`).
  - README diperbarui dengan struktur folder lengkap, penjelasan file pendukung, dan pemberitahuan tentang `Screenshot UI SplitBill.docx`.
  - Dibuat file `Screenshot UI SplitBill.docx` berisi tangkapan layar antarmuka aplikasi.
  - Ditambahkan `.gitignore` untuk mencegah file sensitif/lokal ikut diunggah, dan dilakukan pemeriksaan kredensial pada source code.
  - Proyek diinisialisasi sebagai repository Git, di-commit, dan dipush ke repository GitHub `splitbill` pada branch `main` (setelah autentikasi GitHub tersedia).
  - Verifikasi akhir dilakukan terhadap ketersediaan file di GitHub serta keterbacaan README.
- **Status publikasi:** Push ke GitHub berhasil dan terverifikasi pada 13 Desember 2026.
  - Repository: https://github.com/mybegiaant/splitbill
  - Branch: `main`
  - Commit rilis awal: `a715c1e` — "feat: rilis awal SplitBill dengan dokumentasi lengkap"
  - Seluruh 18 file (source code, SQL, README, prompt history, dan DOCX screenshot) tersedia di repository.
  - README, prompt history, file SQL, dan `Screenshot UI SplitBill.docx` dapat diakses serta diunduh dari GitHub; hash DOCX lokal dan remote identik.

---

## Ringkasan Kronologis

| No | Tanggal | Tahap | Tujuan utama | Hasil |
| --- | --- | --- | --- | --- |
| 1 | 13 Desember 2026 | Pengembangan | Membuat aplikasi SplitBill lengkap (PHP Native + MySQL + Bootstrap 5) | Aplikasi fungsional, database + data contoh, UI responsif, dokumentasi awal |
| 2 | 13 Desember 2026 | Finalisasi | Dokumentasi prompt, update README, file screenshot, publikasi GitHub | Dokumen prompt history, README final, DOCX screenshot, repository GitHub |
