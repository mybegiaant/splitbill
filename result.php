<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/bill_repository.php';

$code = trim((string) ($_GET['code'] ?? ''));
$notFound = false;
$dbError = '';
$result = null;
$shareText = '';
$sessionCode = $code;

if ($code === '') {
    $notFound = true;
} else {
    try {
        $pdo = db();
        $session = find_session_by_code($pdo, $code);

        if ($session === null) {
            $notFound = true;
        } else {
            $bill = load_bill($pdo, $session);

            $members = [];
            foreach ($bill['members'] as $member) {
                $members[$member['id']] = $member['name'];
            }

            $items = [];
            foreach ($bill['items'] as $item) {
                $items[] = [
                    'name'    => $item['name'],
                    'price'   => $item['price'],
                    'qty'     => $item['qty'],
                    'members' => $item['members'],
                ];
            }

            $result = compute_split(
                $members,
                $items,
                (float) $session['tax_percent'],
                (float) $session['service_percent']
            );

            $sessionCode = $session['code'];
            $shareText = build_share_text($result, $sessionCode);
        }
    } catch (Throwable $e) {
        $dbError = 'Database belum siap. Pastikan MySQL berjalan dan database "splitbill" sudah diimpor dari database/splitbill.sql.';
    }
}

$pageTitle = 'Hasil pembagian';
$pageScripts = $result !== null ? ['assets/js/result.js'] : [];
require __DIR__ . '/includes/header.php';
?>
<section class="container sb-page">
    <?php if ($dbError !== ''): ?>
        <div class="state-card">
            <span class="state-icon"><i class="bi bi-database-x" aria-hidden="true"></i></span>
            <h1>Database belum siap</h1>
            <p><?= e($dbError) ?></p>
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <a href="split.php" class="btn btn-sb-primary">Buat sesi baru</a>
                <a href="index.php" class="btn btn-sb-outline">Kembali ke beranda</a>
            </div>
        </div>
    <?php elseif ($notFound): ?>
        <div class="state-card">
            <span class="state-icon"><i class="bi bi-search" aria-hidden="true"></i></span>
            <h1>Sesi tidak ditemukan</h1>
            <p>Kode sesi <strong><?= e($code !== '' ? $code : '-') ?></strong> tidak tersedia. Periksa kembali kodenya atau buat pembagian baru.</p>
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <a href="split.php" class="btn btn-sb-primary">Mulai Hitung</a>
                <a href="result.php?code=DEMO1234" class="btn btn-sb-outline">Lihat contoh hasil</a>
            </div>
        </div>
    <?php else: ?>
        <div class="page-head result-page-head">
            <div>
                <a href="split.php" class="back-link"><i class="bi bi-arrow-left" aria-hidden="true"></i> Bagi tagihan baru</a>
                <h1>Hasil pembagian</h1>
                <p>
                    Kode sesi <span class="code-pill"><?= e($sessionCode) ?></span>
                    <button type="button" class="code-copy" id="copyCodeBtn" data-code="<?= e($sessionCode) ?>" title="Salin kode sesi">
                        <i class="bi bi-copy" aria-hidden="true"></i>
                    </button>
                    <span class="text-muted-sep">&middot;</span>
                    Simpan kode ini untuk membuka hasil kembali.
                </p>
            </div>
            <div class="result-actions">
                <button type="button" class="btn btn-sb-primary" id="copyBtn">
                    <i class="bi bi-clipboard-check" aria-hidden="true"></i> Salin Hasil
                </button>
                <a href="split.php?from=<?= urlencode($sessionCode) ?>" class="btn btn-sb-outline">
                    <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Hitung Ulang
                </a>
                <a href="split.php" class="btn btn-sb-ghost">Sesi Baru</a>
            </div>
        </div>

        <div class="result-hero">
            <div class="result-total">
                <span class="result-total-label">Total tagihan</span>
                <strong><?= rupiah((int) $result['total']) ?></strong>
                <span class="result-total-note">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    Pas tanpa selisih pembulatan
                </span>
            </div>
            <div class="result-meta">
                <div class="result-meta-item">
                    <span>Subtotal</span>
                    <strong><?= rupiah((int) $result['subtotal']) ?></strong>
                </div>
                <div class="result-meta-item">
                    <span>Pajak (<?= format_percent((float) $result['tax_percent']) ?>)</span>
                    <strong><?= rupiah((int) $result['tax']) ?></strong>
                </div>
                <div class="result-meta-item">
                    <span>Biaya layanan (<?= format_percent((float) $result['service_percent']) ?>)</span>
                    <strong><?= rupiah((int) $result['service']) ?></strong>
                </div>
                <div class="result-meta-item">
                    <span>Anggota</span>
                    <strong><?= (int) $result['member_count'] ?> orang</strong>
                </div>
            </div>
        </div>

        <div class="section-head section-head-left">
            <h2>Rincian per anggota</h2>
            <p>Klik &ldquo;Lihat rincian&rdquo; untuk melihat item yang dibayar masing-masing orang.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($result['members'] as $index => $member): ?>
                <div class="col-md-6">
                    <div class="member-card">
                        <div class="member-card-head">
                            <span class="avatar"><?= e(mb_substr($member['name'], 0, 1)) ?></span>
                            <div class="member-card-identity">
                                <span class="member-card-label">Anggota <?= $index + 1 ?></span>
                                <h3><?= e($member['name']) ?></h3>
                            </div>
                            <div class="member-card-total">
                                <span>Harus bayar</span>
                                <strong><?= rupiah((int) $member['total']) ?></strong>
                            </div>
                        </div>

                        <details class="member-breakdown">
                            <summary>
                                Lihat rincian
                                <i class="bi bi-chevron-down" aria-hidden="true"></i>
                            </summary>
                            <div class="breakdown-body">
                                <?php if ($member['items'] === []): ?>
                                    <p class="breakdown-empty">Tidak ikut mengonsumsi item apa pun.</p>
                                <?php else: ?>
                                    <?php foreach ($member['items'] as $item): ?>
                                        <div class="breakdown-line">
                                            <div class="breakdown-line-main">
                                                <span class="breakdown-name"><?= e($item['name']) ?></span>
                                                <span class="breakdown-meta">
                                                    x<?= (int) $item['qty'] ?>
                                                    <?php if ($item['participant_count'] > 1): ?>
                                                        &middot; dibagi <?= (int) $item['participant_count'] ?> orang
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                            <span class="breakdown-amount"><?= rupiah((int) $item['share']) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <div class="breakdown-summary">
                                    <div class="breakdown-line">
                                        <span class="breakdown-name">Subtotal item</span>
                                        <span class="breakdown-amount"><?= rupiah((int) $member['subtotal']) ?></span>
                                    </div>
                                    <div class="breakdown-line">
                                        <span class="breakdown-name">Bagian pajak</span>
                                        <span class="breakdown-amount"><?= rupiah((int) $member['tax']) ?></span>
                                    </div>
                                    <div class="breakdown-line">
                                        <span class="breakdown-name">Bagian layanan</span>
                                        <span class="breakdown-amount"><?= rupiah((int) $member['service']) ?></span>
                                    </div>
                                    <div class="breakdown-line breakdown-line-total">
                                        <span class="breakdown-name">Total</span>
                                        <span class="breakdown-amount"><?= rupiah((int) $member['total']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="result-footnote">
            <div>
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Jumlah semua pembayaran anggota sama persis dengan total tagihan.
                Pajak dan biaya layanan dibagi proporsional sesuai subtotal masing-masing.
            </div>
            <a href="split.php?from=<?= urlencode($sessionCode) ?>" class="result-footnote-link">
                Kembali ubah data <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <textarea id="shareText" class="d-none" readonly aria-hidden="true"><?= e($shareText) ?></textarea>
        <div class="copy-toast" id="copyToast" role="status" aria-live="polite"></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
