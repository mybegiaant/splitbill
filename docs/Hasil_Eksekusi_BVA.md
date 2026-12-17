# Hasil Eksekusi Pengujian BVA

**Aplikasi:** SplitBill  
**Fitur:** Item pesanan — kolom Jumlah  
**Waktu eksekusi:** 17 Desember 2026, 11:25:54 UTC  
**Browser:** Google Chrome headless melalui Playwright  
**Metode:** Pengujian langsung melalui antarmuka `split.php` dan `result.php`  
**Sumber data:** `docs/bukti/hasil_eksekusi.json`

## Data Tetap Seluruh Pengujian

Anggota: Andi, Budi, Citra. Item: `Kopi Susu`, harga Rp 10.000, dibagi ke ketiga anggota. Pajak 0%, biaya layanan 0%. Hanya kolom Jumlah yang diubah.

## Tabel Hasil Pengujian

| ID pengujian | Nilai input | Hasil yang diharapkan | Hasil aktual | Status |
| --- | ---: | --- | --- | --- |
| TC-01 | 9998 | Diterima; total Rp 99.980.000; Andi Rp 33.326.667, Budi Rp 33.326.667, Citra Rp 33.326.666 | Diterima; halaman hasil menampilkan total Rp 99.980.000; Andi Rp 33.326.667, Budi Rp 33.326.667, Citra Rp 33.326.666; rincian `x9998 · dibagi 3 orang`; kode sesi `C6U63PTR` | PASS |
| TC-02 | 9999 | Diterima; total Rp 99.990.000; masing-masing anggota Rp 33.330.000 | Diterima; halaman hasil menampilkan total Rp 99.990.000; ketiga anggota masing-masing Rp 33.330.000; rincian `x9999 · dibagi 3 orang`; kode sesi `PARDKT43` | PASS |
| TC-03 | 10000 | Ditolak; pesan `Jumlah item "Kopi Susu" maksimal 9999.`; tidak ada halaman hasil | Ditolak; aplikasi tetap di `split.php`; pesan `Periksa kembali Jumlah item "Kopi Susu" maksimal 9999.`; tidak ada kode sesi baru | PASS |

## Rincian Bukti per Kasus

### TC-01 — Boundary - 1

- Input sebelum pengiriman: [`TC-01_input.png`](bukti/TC-01_input.png) menunjukkan jumlah `9998`, harga `10000`, ketiga anggota tercentang, pajak dan layanan `0`, serta ringkasan subtotal Rp 99.980.000.
- Respons aplikasi: [`TC-01_hasil.png`](bukti/TC-01_hasil.png) menunjukkan halaman hasil dengan kode sesi `C6U63PTR`, total Rp 99.980.000, dan rincian `x9998` pada ketiga anggota.

### TC-02 — Boundary

- Input sebelum pengiriman: [`TC-02_input.png`](bukti/TC-02_input.png) menunjukkan jumlah `9999` dengan seluruh input lain sama dengan TC-01.
- Respons aplikasi: [`TC-02_hasil.png`](bukti/TC-02_hasil.png) menunjukkan halaman hasil dengan kode sesi `PARDKT43`, total Rp 99.990.000, dan bagian masing-masing anggota Rp 33.330.000.

### TC-03 — Boundary + 1

- Input: [`TC-03_input.png`](bukti/TC-03_input.png) menunjukkan jumlah `10000` dengan seluruh input lain sama dengan TC-01 dan TC-02.
- Respons aplikasi: [`TC-03_respons.png`](bukti/TC-03_respons.png) menunjukkan aplikasi tetap berada di formulir dan menampilkan pesan `Jumlah item "Kopi Susu" maksimal 9999.`. Nilai `10000` masih terlihat pada kolom Jumlah, sehingga input dan respons dapat dibandingkan dalam satu bukti.

## Analisis

Seluruh kasus memperoleh status PASS. Nilai di bawah batas dan tepat pada batas diterima dengan perhitungan yang sesuai. Nilai satu di atas batas ditolak oleh validasi antarmuka sebelum data dikirim ke server. Validasi server di `process.php` tetap menjadi lapisan perlindungan kedua apabila formulir dikirim tanpa JavaScript.

Tidak ditemukan kegagalan selama eksekusi, sehingga tidak diperlukan perbaikan dan pengujian ulang. Seluruh halaman yang diuji mengembalikan HTTP 200 dan tidak mencatat kesalahan JavaScript pada browser (`pageErrors` kosong).
