<?php
require __DIR__ . '/includes/functions.php';

$sample = sample_initial();
$preview = compute_split(
    $sample['members'],
    $sample['items'],
    (float) $sample['tax_percent'],
    (float) $sample['service_percent']
);

$pageTitle = 'Split the bill, not the friendship';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sb-eyebrow"><span class="dot"></span> Gratis, tanpa login</span>
                <h1 class="hero-title">
                    Split the bill,<br>
                    <span class="text-accent">not the friendship.</span>
                </h1>
                <p class="hero-lead">
                    Hitung pembagian tagihan makan bersama dalam hitungan detik.
                    Tentukan siapa menikmati apa, SplitBill yang membagi pajak dan
                    biaya layanan secara proporsional &mdash; tanpa drama.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="split.php" class="btn btn-sb-primary btn-lg">
                        Mulai Hitung <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="#cara-kerja" class="btn btn-sb-outline btn-lg">Lihat cara kerja</a>
                </div>
                <div class="hero-trust">
                    <span><i class="bi bi-check2-circle" aria-hidden="true"></i> Tanpa login</span>
                    <span><i class="bi bi-check2-circle" aria-hidden="true"></i> Pas sampai rupiah terakhir</span>
                    <span><i class="bi bi-check2-circle" aria-hidden="true"></i> Siap dibagikan</span>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="preview-wrap">
                    <div class="preview-card">
                        <div class="preview-head">
                            <div>
                                <div class="preview-kicker">Contoh pembagian</div>
                                <div class="preview-total"><?= rupiah((int) $preview['total']) ?></div>
                                <div class="preview-sub">
                                    <?= (int) $preview['member_count'] ?> anggota &middot;
                                    <?= (int) $preview['item_count'] ?> item &middot; pajak <?= format_percent((float) $preview['tax_percent']) ?>
                                </div>
                            </div>
                            <span class="preview-badge"><i class="bi bi-receipt" aria-hidden="true"></i> Demo</span>
                        </div>

                        <div class="preview-members">
                            <?php foreach ($preview['members'] as $member): ?>
                                <div class="preview-member">
                                    <span class="avatar avatar-sm"><?= e(mb_substr($member['name'], 0, 1)) ?></span>
                                    <span class="preview-member-name"><?= e($member['name']) ?></span>
                                    <span class="preview-member-items"><?= count($member['items']) ?> item</span>
                                    <span class="preview-member-amount"><?= rupiah((int) $member['total']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="preview-foot">
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            Pajak &amp; biaya layanan sudah dibagi proporsional sesuai porsi tiap orang.
                        </div>
                    </div>

                    <div class="floating-chip floating-chip-1">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i> Tanpa pembulatan
                    </div>
                    <div class="floating-chip floating-chip-2">
                        <i class="bi bi-share" aria-hidden="true"></i> Siap dibagikan
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="cara-kerja">
    <div class="container">
        <div class="section-head">
            <span class="sb-eyebrow"><span class="dot"></span> Cara kerja</span>
            <h2>Tiga langkah, tagihan beres.</h2>
            <p>Tanpa perhitungan manual, tanpa perlu install aplikasi tambahan.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <span class="feature-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                    <span class="feature-step">Langkah 1</span>
                    <h3>Tambah anggota &amp; pesanan</h3>
                    <p>Masukkan nama teman-temanmu, lalu catat menu, harga, dan jumlahnya.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <span class="feature-icon"><i class="bi bi-check2-square" aria-hidden="true"></i></span>
                    <span class="feature-step">Langkah 2</span>
                    <h3>Tandai siapa menikmati apa</h3>
                    <p>Setiap item bisa dibagi ke beberapa orang. Pajak dan layanan ikut terbagi otomatis.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <span class="feature-icon"><i class="bi bi-send" aria-hidden="true"></i></span>
                    <span class="feature-step">Langkah 3</span>
                    <h3>Bagikan hasilnya</h3>
                    <p>Salin rincian pembayaran tiap anggota dan kirim lewat WhatsApp atau chat lainnya.</p>
                </div>
            </div>
        </div>

        <div class="cta-banner mt-4 mt-lg-5">
            <div>
                <h2>Siap membagi tagihan berikutnya?</h2>
                <p>Gratis, cepat, dan hasilnya bisa langsung dibagikan ke grup.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="split.php" class="btn btn-sb-light btn-lg">Mulai Hitung</a>
                <a href="result.php?code=DEMO1234" class="btn btn-sb-outline-light btn-lg">
                    Lihat contoh hasil
                </a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
