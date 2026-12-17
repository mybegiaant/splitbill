<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/bill_repository.php';

session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$errors = [];
$initial = null;
$notice = '';

if (!empty($_SESSION['splitbill_errors'])) {
    $errors = $_SESSION['splitbill_errors'];
    unset($_SESSION['splitbill_errors']);
}

if (isset($_SESSION['splitbill_old'])) {
    $initial = $_SESSION['splitbill_old'];
    unset($_SESSION['splitbill_old']);
}

$fromCode = trim((string) ($_GET['from'] ?? ''));

if ($initial === null && $fromCode !== '') {
    try {
        $pdo = db();
        $existing = find_session_by_code($pdo, $fromCode);

        if ($existing !== null) {
            $bill = load_bill($pdo, $existing);
            $initial = session_to_initial($bill);
            $notice = 'Data dari sesi ' . $existing['code'] . ' berhasil dimuat. Ubah jika perlu, lalu hitung ulang.';
        } else {
            $errors[] = 'Sesi dengan kode "' . $fromCode . '" tidak ditemukan.';
        }
    } catch (Throwable $e) {
        $notice = 'Data sesi lama tidak dapat dimuat karena database belum siap. Kamu tetap bisa mengisi form baru.';
    }
}

$jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
$initialJson = $initial === null ? 'null' : json_encode($initial, $jsonFlags);
$sampleJson = json_encode(sample_initial(), $jsonFlags);

$pageTitle = 'Bagi tagihan';
$pageScripts = ['assets/js/split.js'];
require __DIR__ . '/includes/header.php';
?>
<section class="container sb-page">
    <div class="page-head">
        <a href="index.php" class="back-link"><i class="bi bi-arrow-left" aria-hidden="true"></i> Beranda</a>
        <h1>Bagi tagihan</h1>
        <p>Tambahkan anggota, isi pesanan, lalu tentukan siapa saja yang menikmati setiap item.</p>
    </div>

    <?php if ($errors !== []): ?>
        <div class="sb-alert sb-alert-danger" role="alert">
            <div class="sb-alert-title">
                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                Ada yang perlu diperbaiki
            </div>
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $error): ?>
                    <li><?= e((string) $error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($notice !== ''): ?>
        <div class="sb-alert sb-alert-info" role="status">
            <i class="bi bi-info-circle" aria-hidden="true"></i> <?= e($notice) ?>
        </div>
    <?php endif; ?>

    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <form id="splitForm" method="post" action="process.php" novalidate>
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">

                <div class="sb-card">
                    <div class="step-head">
                        <span class="step-badge">1</span>
                        <div>
                            <h2>Anggota</h2>
                            <p>Siapa saja yang ikut dalam pembayaran ini?</p>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <input
                            type="text"
                            id="memberName"
                            class="form-control"
                            placeholder="Nama anggota, mis. Andi"
                            maxlength="60"
                            autocomplete="off"
                        >
                        <button type="button" id="addMemberBtn" class="btn btn-sb-dark flex-shrink-0">
                            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah
                        </button>
                    </div>

                    <div id="memberList" class="member-list"></div>
                    <div id="memberEmpty" class="empty-hint">
                        Belum ada anggota. Tambahkan minimal 1 nama untuk mulai.
                    </div>
                </div>

                <div class="sb-card">
                    <div class="step-head">
                        <span class="step-badge">2</span>
                        <div>
                            <h2>Item pesanan</h2>
                            <p>Masukkan menu atau barang, harga, jumlah (1&ndash;9999), dan siapa yang ikut menikmatinya.</p>
                        </div>
                    </div>

                    <div id="itemList" class="item-list"></div>
                    <div id="itemEmpty" class="empty-hint d-none">
                        Belum ada item. Klik tombol di bawah untuk menambahkan pesanan.
                    </div>

                    <button type="button" id="addItemBtn" class="btn btn-sb-soft w-100 mt-3">
                        <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Item
                    </button>
                </div>

                <div class="sb-card">
                    <div class="step-head">
                        <span class="step-badge">3</span>
                        <div>
                            <h2>Pajak &amp; biaya layanan</h2>
                            <p>Opsional. Isi persentase dari subtotal, atau biarkan 0.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="taxPercent" class="form-label">Pajak (PPN)</label>
                            <div class="input-group">
                                <input
                                    type="number" inputmode="decimal" min="0" max="100" step="0.01"
                                    id="taxPercent" name="tax_percent" class="form-control"
                                    placeholder="0" value=""
                                >
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="preset-row">
                                <span>Preset:</span>
                                <button type="button" class="preset-chip" data-target="taxPercent" data-value="0">0%</button>
                                <button type="button" class="preset-chip" data-target="taxPercent" data-value="10">10%</button>
                                <button type="button" class="preset-chip" data-target="taxPercent" data-value="11">11%</button>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="servicePercent" class="form-label">Biaya layanan</label>
                            <div class="input-group">
                                <input
                                    type="number" inputmode="decimal" min="0" max="100" step="0.01"
                                    id="servicePercent" name="service_percent" class="form-control"
                                    placeholder="0" value=""
                                >
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="preset-row">
                                <span>Preset:</span>
                                <button type="button" class="preset-chip" data-target="servicePercent" data-value="0">0%</button>
                                <button type="button" class="preset-chip" data-target="servicePercent" data-value="5">5%</button>
                                <button type="button" class="preset-chip" data-target="servicePercent" data-value="10">10%</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="formError" class="sb-alert sb-alert-danger d-none" role="alert"></div>

                <div class="form-actions">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" id="loadSampleBtn" class="btn btn-sb-outline">
                            <i class="bi bi-magic" aria-hidden="true"></i> Muat Data Contoh
                        </button>
                        <button type="button" id="resetBtn" class="btn btn-sb-ghost">Kosongkan</button>
                    </div>
                    <button type="submit" class="btn btn-sb-primary btn-lg">
                        <i class="bi bi-calculator" aria-hidden="true"></i> Hitung Tagihan
                    </button>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <aside class="sb-summary">
                <div class="summary-head">
                    <span class="summary-icon"><i class="bi bi-receipt-cutoff" aria-hidden="true"></i></span>
                    <div>
                        <h2>Ringkasan</h2>
                        <p>Terisi otomatis saat kamu mengetik.</p>
                    </div>
                </div>

                <div class="summary-stats">
                    <div><strong id="liveMemberCount">0</strong><span>Anggota</span></div>
                    <div><strong id="liveItemCount">0</strong><span>Item</span></div>
                </div>

                <div class="summary-rows">
                    <div class="summary-row"><span>Subtotal</span><strong id="liveSubtotal">Rp 0</strong></div>
                    <div class="summary-row"><span id="liveTaxLabel">Pajak (0%)</span><strong id="liveTax">Rp 0</strong></div>
                    <div class="summary-row"><span id="liveServiceLabel">Biaya layanan (0%)</span><strong id="liveService">Rp 0</strong></div>
                </div>

                <div class="summary-total">
                    <span>Perkiraan total</span>
                    <strong id="liveTotal">Rp 0</strong>
                </div>

                <p class="summary-note">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    Pembagian detail per anggota, termasuk pajak dan layanan, dihitung di halaman hasil.
                </p>

                <a href="result.php?code=DEMO1234" class="summary-demo-link">
                    Lihat contoh hasil <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </aside>
        </div>
    </div>
</section>

<script>
    window.INITIAL_DATA = <?= $initialJson ?>;
    window.SAMPLE_DATA = <?= $sampleJson ?>;
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
