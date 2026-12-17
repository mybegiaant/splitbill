# Lampiran Sesi Chat LLM

**Topik:** Pengembangan dan pengujian BVA aplikasi SplitBill  
**Periode:** 13–17 Desember 2026  
**Format:** Ringkasan kronologis prompt dan respons yang relevan  
**Penyusun:** Moh. Rahmansyah Tilolango

> Keterangan: tidak ada password, API key, atau token akses yang dicantumkan dalam sesi ini. Apabila data sensitif muncul, nilainya ditulis sebagai `[disembunyikan]`.

## Entri 1 — Pengembangan awal aplikasi (13 Desember 2026)

**Prompt pengguna (ringkasan):** Buat aplikasi web SplitBill untuk membagi tagihan otomatis dengan PHP Native, MySQL/PDO, Bootstrap 5, alur tanpa login, input anggota dan item, pemilihan peserta per item, pajak/layanan opsional, rincian per anggota, tombol salin hasil, data contoh, serta README. Teks lengkap prompt tersedia di `docs/PROMPT_HISTORY.md`.

**Respons LLM (ringkasan):** LLM memeriksa kondisi proyek, melengkapi landing page, formulir, halaman hasil, validasi server, repository database, helper perhitungan, stylesheet, skema SQL dengan sesi `DEMO1234`, serta tombol salin hasil dan kode sesi. Perhitungan memakai rupiah bulat dan metode *largest remainder*. Verifikasi awal meliputi `php -l`, import database, uji alur end-to-end, validasi sesi demo, dan 300 kasus acak pembulatan tanpa kegagalan.

## Entri 2 — Finalisasi dan publikasi awal (13 Desember 2026)

**Prompt pengguna (ringkasan):** Dokumentasikan seluruh riwayat prompt, perbarui README dengan struktur folder dan penjelasan `Screenshot UI SplitBill.docx`, periksa kredensial sensitif, buat/gunakan repository GitHub `splitbill`, commit, push ke `main`, lalu verifikasi unggahan. Teks lengkap prompt tersedia di `docs/PROMPT_HISTORY.md`.

**Respons LLM (ringkasan):** LLM membuat `docs/PROMPT_HISTORY.md`, memperbarui README, menambahkan `.gitignore`, melakukan commit dan push ke `https://github.com/mybegiaant/splitbill`, lalu memverifikasi ketersediaan berkas. Commit awal: `a715c1e`, dilanjutkan `73c5cc3` untuk pembaruan riwayat prompt.

## Entri 3 — Permintaan lanjutan UTS (17 Desember 2026)

**Prompt pengguna (ringkasan):**
Melanjutkan aplikasi web PHP SplitBill untuk UTS Pengujian Perangkat Lunak. Menjaga identitas dan struktur aplikasi, menambah sekitar tiga fitur yang berfungsi, memilih satu aturan batas untuk BVA, menyusun tiga kasus uji (Boundary - 1, Boundary, Boundary + 1), menetapkan ekspektasi sebelum eksekusi, menguji langsung melalui antarmuka, mengambil screenshot, dan menyusun laporan PDF, README, dokumentasi kasus uji, serta repository GitHub. Hasil pengujian tidak boleh dikarang.

**Respons LLM (ringkasan):**
Source code diperiksa lebih dulu. Aplikasi ternyata sudah memakai PHP native, PDO/MySQL, Bootstrap, dan arsitektur `index.php`, `split.php`, `process.php`, `result.php`, `includes/`, `assets/`, serta `database/`. LLM mengusulkan mempertahankan arsitektur tersebut, memilih batas atas jumlah item (9999) karena mudah diverifikasi melalui kolom `Jumlah`, serta menyelaraskan validasi sisi klien dan server sebelum pengujian.

## Entri 4 — Konfirmasi repository

**Prompt pengguna:** `Saya sediakan URL repo`

**Respons LLM (ringkasan):**
LLM melanjutkan perubahan kode dan dokumentasi tanpa menautkan repository secara manual, lalu meminta URL repository agar laporan tidak memuat tautan rekaan.

## Entri 5 — Penundaan pengiriman URL

**Prompt pengguna:** `Akan saya kirim`

**Respons LLM (ringkasan):**
LLM tetap melanjutkan tahap teknis: penyesuaian validasi batas pada `assets/js/split.js`, pembuatan dokumen perancangan BVA, automasi pengujian antarmuka dengan Playwright, eksekusi tiga kasus uji, dan penyimpanan screenshot.

## Entri 6 — URL repository

**Prompt pengguna:** `https://github.com/mybegiaant/splitbill`

**Respons LLM (ringkasan):**
URL tersebut dicatat sebagai tautan repository pada README dan laporan. LLM melakukan integrasi dengan riwayat repository yang sudah ada, termasuk `docs/PROMPT_HISTORY.md` dan `Screenshot UI SplitBill.docx`.

## Entri 7 — Email author commit

**Prompt pengguna:** `aan.tilolango.ar@gmail.com`

**Respons LLM (ringkasan):**
Alamat tersebut dipakai sebagai author untuk commit lokal. Kata sandi, token, dan kunci API tidak diminta maupun disimpan.

## Entri 8 — Hasil eksekusi BVA

**Prompt pengguna (implisit dari tugas):** Lanjutkan penyusunan laporan dan bukti pengujian berdasarkan eksekusi sebenarnya.

**Respons LLM (ringkasan):**
Hasil eksekusi yang dicatat: TC-01 PASS dengan kode sesi `C6U63PTR`, TC-02 PASS dengan kode sesi `PARDKT43`, dan TC-03 PASS karena nilai `10000` ditolak dengan pesan batas maksimal 9999. Screenshot dibuat untuk setiap kasus, data aktual disimpan dalam `docs/bukti/hasil_eksekusi.json`, dan tidak ada kegagalan yang perlu diperbaiki atau diuji ulang.

## Ringkasan Perubahan Berbasis Diskusi

1. Riwayat prompt pengembangan awal dipertahankan di `docs/PROMPT_HISTORY.md`.
2. Label kolom jumlah diubah menjadi `Jumlah (1–9999)` agar batas terlihat pengguna.
3. Validasi klien ditambahkan untuk menolak jumlah lebih dari 9999 dan harga lebih dari Rp 999.999.999.
4. Validasi server yang sudah ada dipertahankan sebagai lapisan kedua.
5. Dokumen perancangan BVA disusun sebelum eksekusi.
6. Pengujian dijalankan melalui browser, bukan hanya melalui kode atau database.
7. Laporan PDF, bukti screenshot, dan hasil eksekusi JSON disimpan di repository.
