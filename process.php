<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/bill_repository.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: split.php');
    exit;
}

$csrfValid = isset($_SESSION['csrf'], $_POST['csrf'])
    && is_string($_POST['csrf'])
    && hash_equals($_SESSION['csrf'], $_POST['csrf']);

if (!$csrfValid) {
    header('Location: split.php');
    exit;
}

$errors = [];

$rawMembers = $_POST['members'] ?? [];
if (!is_array($rawMembers)) {
    $rawMembers = [];
}

$members = [];
$uidToIndex = [];

foreach ($rawMembers as $uid => $name) {
    $name = trim((string) $name);

    if ($name === '') {
        continue;
    }

    if (mb_strlen($name) > 60) {
        $errors[] = 'Nama anggota maksimal 60 karakter.';
        $name = mb_substr($name, 0, 60);
    }

    $uidToIndex[(string) $uid] = count($members);
    $members[] = $name;
}

if (count($members) === 0) {
    $errors[] = 'Tambahkan minimal satu anggota sebelum menghitung tagihan.';
}

$rawItemNames = $_POST['item_name'] ?? [];
$rawItemPrices = $_POST['item_price'] ?? [];
$rawItemQtys = $_POST['item_qty'] ?? [];
$rawItemMembers = $_POST['item_members'] ?? [];

if (!is_array($rawItemNames)) {
    $rawItemNames = [];
}
if (!is_array($rawItemPrices)) {
    $rawItemPrices = [];
}
if (!is_array($rawItemQtys)) {
    $rawItemQtys = [];
}
if (!is_array($rawItemMembers)) {
    $rawItemMembers = [];
}

$items = [];
$oldItems = [];
$hasItem = false;

foreach ($rawItemNames as $uid => $rawName) {
    $rawName = trim((string) $rawName);
    $rawPrice = trim((string) ($rawItemPrices[$uid] ?? ''));
    $rawQty = trim((string) ($rawItemQtys[$uid] ?? ''));
    $rawSelected = $rawItemMembers[$uid] ?? [];

    if (!is_array($rawSelected)) {
        $rawSelected = [$rawSelected];
    }

    $selectedIndexes = [];
    foreach ($rawSelected as $memberUid) {
        $memberUid = (string) $memberUid;
        if (isset($uidToIndex[$memberUid]) && !in_array($uidToIndex[$memberUid], $selectedIndexes, true)) {
            $selectedIndexes[] = $uidToIndex[$memberUid];
        }
    }

    $isEmptyRow = $rawName === '' && $rawPrice === '';

    if ($isEmptyRow) {
        continue;
    }

    $hasItem = true;
    $price = parse_price($rawPrice);
    $qty = parse_quantity($rawQty);
    $label = $rawName !== '' ? '"' . $rawName . '"' : '#' . (count($oldItems) + 1);
    $valid = true;

    if ($rawName === '') {
        $errors[] = 'Nama item ' . $label . ' wajib diisi.';
        $valid = false;
    } elseif (mb_strlen($rawName) > 100) {
        $errors[] = 'Nama item ' . $label . ' maksimal 100 karakter.';
        $rawName = mb_substr($rawName, 0, 100);
        $valid = false;
    }

    if ($price <= 0) {
        $errors[] = 'Harga item ' . $label . ' harus lebih dari 0.';
        $valid = false;
    } elseif ($price > 999999999) {
        $errors[] = 'Harga item ' . $label . ' terlalu besar (maksimal Rp 999.999.999).';
        $valid = false;
    }

    if ($qty < 1) {
        $errors[] = 'Jumlah item ' . $label . ' minimal 1.';
        $valid = false;
    } elseif ($qty > 9999) {
        $errors[] = 'Jumlah item ' . $label . ' maksimal 9999.';
        $valid = false;
    }

    if ($selectedIndexes === []) {
        $errors[] = 'Pilih minimal satu anggota untuk item ' . $label . '.';
        $valid = false;
    }

    $oldItems[] = [
        'name'    => $rawName,
        'price'   => $rawPrice,
        'qty'     => $rawQty === '' ? '1' : $rawQty,
        'members' => $selectedIndexes,
    ];

    if ($valid) {
        $items[] = [
            'name'    => $rawName,
            'price'   => $price,
            'qty'     => $qty,
            'members' => $selectedIndexes,
        ];
    }
}

if (!$hasItem) {
    $errors[] = 'Tambahkan minimal satu item pesanan.';
}

if (count($members) > 100) {
    $errors[] = 'Maksimal 100 anggota dalam satu sesi.';
}

if (count($oldItems) > 200) {
    $errors[] = 'Maksimal 200 item dalam satu sesi.';
}

$rawTax = trim((string) ($_POST['tax_percent'] ?? ''));
$rawService = trim((string) ($_POST['service_percent'] ?? ''));

$tax = parse_percent($rawTax);
$service = parse_percent($rawService);

$taxClean = str_replace(',', '.', str_replace(['%', ' '], '', $rawTax));
if ($rawTax !== '' && (!is_numeric($taxClean) || (float) $taxClean < 0 || (float) $taxClean > 100)) {
    $errors[] = 'Pajak harus berupa angka antara 0 dan 100 persen.';
}

$serviceClean = str_replace(',', '.', str_replace(['%', ' '], '', $rawService));
if ($rawService !== '' && (!is_numeric($serviceClean) || (float) $serviceClean < 0 || (float) $serviceClean > 100)) {
    $errors[] = 'Biaya layanan harus berupa angka antara 0 dan 100 persen.';
}

$oldData = [
    'members'         => $members,
    'items'           => $oldItems,
    'tax_percent'     => $rawTax,
    'service_percent' => $rawService,
];

if ($errors !== []) {
    $_SESSION['splitbill_old'] = $oldData;
    $_SESSION['splitbill_errors'] = $errors;
    header('Location: split.php');
    exit;
}

try {
    $pdo = db();
    $code = save_bill($pdo, [
        'members'         => $members,
        'items'           => $items,
        'tax_percent'     => $tax,
        'service_percent' => $service,
    ]);

    header('Location: result.php?code=' . urlencode($code));
    exit;
} catch (Throwable $e) {
    $_SESSION['splitbill_old'] = $oldData;
    $_SESSION['splitbill_errors'] = [
        'Tagihan gagal disimpan. Pastikan MySQL berjalan dan database "splitbill" sudah diimpor dari database/splitbill.sql.',
    ];
    header('Location: split.php');
    exit;
}
