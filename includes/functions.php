<?php

/**
 * Kumpulan helper untuk SplitBill.
 *
 * Semua nominal dihitung dalam satuan RUPIAH BULAT (integer) supaya
 * tidak ada selisih akibat pembulatan. Sisa pembagian dibagikan satu per
 * satu ke anggota paling depan sehingga jumlah akhir selalu pas.
 */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Mengubah input harga (mis. "25.000" atau "Rp 25.000") menjadi integer.
 */
function parse_price(string $input): int
{
    $digits = preg_replace('/[^0-9]/', '', $input);

    return $digits === '' ? 0 : (int) $digits;
}

/**
 * Mengubah input kuantitas menjadi integer (minimal 0).
 */
function parse_quantity(string $input): int
{
    $digits = preg_replace('/[^0-9]/', '', $input);

    return $digits === '' ? 0 : (int) $digits;
}

/**
 * Mengubah input persen (bisa memakai koma) menjadi float.
 */
function parse_percent(string $input): float
{
    $clean = str_replace(['%', ' ', ','], ['', '', '.'], trim($input));

    if ($clean === '' || !is_numeric($clean)) {
        return 0.0;
    }

    return max(0.0, (float) $clean);
}

function format_percent(float $percent): string
{
    $formatted = number_format($percent, 2, ',', '.');
    $formatted = rtrim(rtrim($formatted, '0'), ',');

    return ($formatted === '' ? '0' : $formatted) . '%';
}

/**
 * Membagi nominal secara merata ke daftar key.
 * Sisa 1 rupiah diberikan berurutan ke anggota terdepan.
 *
 * @param array<int|string> $keys
 * @return array<int|string, int>
 */
function split_even(int $amount, array $keys): array
{
    $result = [];
    $count = count($keys);

    if ($count === 0) {
        return $result;
    }

    $base = intdiv($amount, $count);
    $remainder = $amount % $count;

    foreach (array_values($keys) as $index => $key) {
        $result[$key] = $base + ($index < $remainder ? 1 : 0);
    }

    return $result;
}

/**
 * Membagi nominal secara proporsional memakai metode largest remainder
 * sehingga total hasil pembagian selalu sama dengan nominal asal.
 *
 * @param array<int|string, int> $weights
 * @return array<int|string, int>
 */
function allocate_proportional(int $total, array $weights): array
{
    $result = array_fill_keys(array_keys($weights), 0);
    $sum = array_sum($weights);

    if ($total === 0 || $sum <= 0) {
        return $result;
    }

    $remainders = [];
    $assigned = 0;
    $useBc = function_exists('bcmul');

    foreach ($weights as $key => $weight) {
        if ($useBc) {
            $numerator = bcmul((string) $total, (string) $weight, 0);
            $share = (int) bcdiv($numerator, (string) $sum, 0);
            $remainder = (int) bcsub($numerator, bcmul((string) $share, (string) $sum, 0), 0);
        } else {
            $exact = $total * $weight / $sum;
            $share = (int) floor($exact);
            $remainder = $exact - $share;
        }

        $result[$key] = $share;
        $remainders[$key] = $remainder;
        $assigned += $share;
    }

    $left = $total - $assigned;
    arsort($remainders);

    foreach ($remainders as $key => $remainder) {
        if ($left <= 0) {
            break;
        }
        $result[$key]++;
        $left--;
    }

    return $result;
}

/**
 * Menghitung pembagian tagihan.
 *
 * @param array<int|string, string> $members  key => nama anggota
 * @param array<int, array{name: string, price: int, qty: int, members: array<int|string>}> $items
 * @return array<string, mixed>
 */
function compute_split(array $members, array $items, float $taxPercent, float $servicePercent): array
{
    $order = [];
    foreach (array_keys($members) as $index => $key) {
        $order[$key] = $index;
    }

    $subtotals = array_fill_keys(array_keys($members), 0);
    $perMemberItems = array_fill_keys(array_keys($members), []);
    $subtotal = 0;
    $processedItems = [];

    foreach ($items as $item) {
        $price = (int) ($item['price'] ?? 0);
        $qty = (int) ($item['qty'] ?? 0);
        $lineTotal = $price * $qty;
        $name = trim((string) ($item['name'] ?? ''));

        $participants = [];
        foreach (($item['members'] ?? []) as $key) {
            $key = is_int($key) ? $key : (int) $key;
            if (array_key_exists($key, $members) && !in_array($key, $participants, true)) {
                $participants[] = $key;
            }
        }

        usort($participants, static function ($a, $b) use ($order) {
            return ($order[$a] ?? 0) <=> ($order[$b] ?? 0);
        });

        if ($name === '' || $qty < 1 || $lineTotal <= 0 || $participants === []) {
            continue;
        }

        $shares = split_even($lineTotal, $participants);
        $participantCount = count($participants);

        foreach ($shares as $key => $share) {
            $subtotals[$key] += $share;
            $perMemberItems[$key][] = [
                'name'              => $name,
                'price'             => $price,
                'qty'               => $qty,
                'line_total'        => $lineTotal,
                'share'             => $share,
                'participant_count' => $participantCount,
            ];
        }

        $subtotal += $lineTotal;
        $processedItems[] = [
            'name'        => $name,
            'price'       => $price,
            'qty'         => $qty,
            'line_total'  => $lineTotal,
            'participants'=> $participants,
            'shares'      => $shares,
        ];
    }

    $tax = (int) round($subtotal * $taxPercent / 100);
    $service = (int) round($subtotal * $servicePercent / 100);

    $taxAllocation = allocate_proportional($tax, $subtotals);
    $serviceAllocation = allocate_proportional($service, $subtotals);

    $resultMembers = [];
    $total = 0;

    foreach ($members as $key => $name) {
        $memberTotal = $subtotals[$key] + $taxAllocation[$key] + $serviceAllocation[$key];
        $total += $memberTotal;

        $resultMembers[] = [
            'key'      => $key,
            'name'     => $name,
            'items'    => $perMemberItems[$key],
            'subtotal' => $subtotals[$key],
            'tax'      => $taxAllocation[$key],
            'service'  => $serviceAllocation[$key],
            'total'    => $memberTotal,
        ];
    }

    return [
        'members'         => $resultMembers,
        'items'           => $processedItems,
        'subtotal'        => $subtotal,
        'tax'             => $tax,
        'service'         => $service,
        'total'           => $total,
        'tax_percent'     => $taxPercent,
        'service_percent' => $servicePercent,
        'member_count'    => count($resultMembers),
        'item_count'      => count($processedItems),
    ];
}

/**
 * Data contoh yang dipakai di landing page, tombol "Muat Data Contoh",
 * dan data seed database.
 *
 * @return array<string, mixed>
 */
function sample_initial(): array
{
    return [
        'members' => ['Andi', 'Budi', 'Citra', 'Dewi'],
        'items'   => [
            ['name' => 'Nasi Goreng Spesial', 'price' => 32000, 'qty' => 1, 'members' => [0, 1]],
            ['name' => 'Mie Ayam Bakso', 'price' => 28000, 'qty' => 2, 'members' => [2, 3]],
            ['name' => 'Es Teh Manis', 'price' => 8000, 'qty' => 4, 'members' => [0, 1, 2, 3]],
            ['name' => 'Ayam Bakar Madu', 'price' => 35000, 'qty' => 1, 'members' => [0, 2]],
        ],
        'tax_percent'     => 10,
        'service_percent' => 5,
    ];
}

/**
 * Membuat teks hasil pembagian yang siap dibagikan (WhatsApp, dll).
 */
function build_share_text(array $result, string $code = ''): string
{
    $lines = [];
    $lines[] = 'SplitBill - Pembagian Tagihan';

    if ($code !== '') {
        $lines[] = 'Kode sesi: ' . $code;
    }

    $lines[] = '';
    $lines[] = 'Total tagihan: ' . rupiah((int) $result['total']);
    $lines[] = 'Subtotal: ' . rupiah((int) $result['subtotal']);
    $lines[] = 'Pajak (' . format_percent((float) $result['tax_percent']) . '): ' . rupiah((int) $result['tax']);
    $lines[] = 'Biaya layanan (' . format_percent((float) $result['service_percent']) . '): ' . rupiah((int) $result['service']);
    $lines[] = '';
    $lines[] = 'Rincian per anggota:';

    foreach ($result['members'] as $index => $member) {
        $lines[] = ($index + 1) . '. ' . $member['name'] . ' - ' . rupiah((int) $member['total']);

        foreach ($member['items'] as $item) {
            $line = '   - ' . $item['name'] . ' x' . $item['qty'] . ': ' . rupiah((int) $item['share']);
            if ($item['participant_count'] > 1) {
                $line .= ' (dibagi ' . $item['participant_count'] . ' orang)';
            }
            $lines[] = $line;
        }

        if ($member['tax'] > 0) {
            $lines[] = '   - Pajak: ' . rupiah((int) $member['tax']);
        }
        if ($member['service'] > 0) {
            $lines[] = '   - Biaya layanan: ' . rupiah((int) $member['service']);
        }

        $lines[] = '   Subtotal: ' . rupiah((int) $member['subtotal']);
    }

    $lines[] = '';
    $lines[] = 'Dibuat dengan SplitBill.';

    return implode("\n", $lines);
}
