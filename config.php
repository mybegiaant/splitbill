<?php

/*
 * Konfigurasi aplikasi SplitBill.
 *
 * Nilai default disesuaikan untuk instalasi Laragon / XAMPP lokal
 * (user "root" tanpa password). Kamu bisa mengubahnya langsung di sini
 * atau melalui environment variable.
 */

return [
    'db' => [
        'host' => getenv('SPLITBILL_DB_HOST') ?: '127.0.0.1',
        'port' => getenv('SPLITBILL_DB_PORT') ?: '3306',
        'name' => getenv('SPLITBILL_DB_NAME') ?: 'splitbill',
        'user' => getenv('SPLITBILL_DB_USER') ?: 'root',
        'pass' => getenv('SPLITBILL_DB_PASS') ?: '',
    ],
];
