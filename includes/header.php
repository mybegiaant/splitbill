<?php
$pageTitle = $pageTitle ?? 'Split the bill, not the friendship';
$pageScripts = $pageScripts ?? [];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SplitBill membantu sekelompok orang membagi tagihan makanan, minuman, dan pengeluaran bersama secara adil dan otomatis.">
    <title><?= e($pageTitle) ?> &middot; SplitBill</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<header class="sb-header">
    <div class="container d-flex align-items-center justify-content-between gap-3 py-3">
        <a class="sb-brand" href="index.php" aria-label="SplitBill - Beranda">
            <span class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3.5-2-3.5 2-3.5-2L5 21V3z"></path>
                    <path d="M9 8h6M9 12h6M9 16h4"></path>
                </svg>
            </span>
            <span class="brand-name">SplitBill</span>
        </a>
        <nav class="d-flex align-items-center gap-2">
            <a class="btn btn-sb-ghost d-none d-sm-inline-flex" href="result.php?code=DEMO1234">
                <i class="bi bi-stars" aria-hidden="true"></i> Contoh hasil
            </a>
            <a class="btn btn-sb-primary" href="split.php">Mulai Hitung</a>
        </nav>
    </div>
</header>
<main class="sb-main">
