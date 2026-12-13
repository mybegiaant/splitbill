<?php

/**
 * Repository sesi pembagian tagihan (PDO + prepared statements).
 */

function find_session_by_code(PDO $pdo, string $code): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM bill_sessions WHERE code = ? LIMIT 1');
    $stmt->execute([strtoupper(trim($code))]);
    $session = $stmt->fetch();

    return $session ?: null;
}

/**
 * Mengambil anggota dan item milik sebuah sesi.
 *
 * @return array{session: array, members: array<int, array{id:int,name:string}>, items: array<int, array{id:int,name:string,price:int,qty:int,members:array<int,int>}>}
 */
function load_bill(PDO $pdo, array $session): array
{
    $sessionId = (int) $session['id'];

    $memberStmt = $pdo->prepare(
        'SELECT id, name FROM members WHERE session_id = ? ORDER BY sort_order ASC, id ASC'
    );
    $memberStmt->execute([$sessionId]);

    $members = [];
    foreach ($memberStmt->fetchAll() as $row) {
        $members[] = [
            'id'   => (int) $row['id'],
            'name' => $row['name'],
        ];
    }

    $itemStmt = $pdo->prepare(
        'SELECT id, name, price, quantity FROM items WHERE session_id = ? ORDER BY sort_order ASC, id ASC'
    );
    $itemStmt->execute([$sessionId]);

    $items = [];
    foreach ($itemStmt->fetchAll() as $row) {
        $items[(int) $row['id']] = [
            'id'      => (int) $row['id'],
            'name'    => $row['name'],
            'price'   => (int) $row['price'],
            'qty'     => (int) $row['quantity'],
            'members' => [],
        ];
    }

    if ($items !== []) {
        $linkStmt = $pdo->prepare(
            'SELECT im.item_id, im.member_id
             FROM item_members im
             INNER JOIN items i ON i.id = im.item_id
             INNER JOIN members m ON m.id = im.member_id
             WHERE i.session_id = ?
             ORDER BY m.sort_order ASC, m.id ASC'
        );
        $linkStmt->execute([$sessionId]);

        foreach ($linkStmt->fetchAll() as $row) {
            $itemId = (int) $row['item_id'];
            if (isset($items[$itemId])) {
                $items[$itemId]['members'][] = (int) $row['member_id'];
            }
        }
    }

    return [
        'session' => $session,
        'members' => $members,
        'items'   => array_values($items),
    ];
}

/**
 * Mengubah data sesi dari database menjadi struktur INITIAL_DATA
 * yang dipakai form split (index anggota, bukan id database).
 */
function session_to_initial(array $bill): array
{
    $members = [];
    $indexById = [];

    foreach ($bill['members'] as $index => $member) {
        $members[] = $member['name'];
        $indexById[$member['id']] = $index;
    }

    $items = [];
    foreach ($bill['items'] as $item) {
        $memberIndexes = [];
        foreach ($item['members'] as $memberId) {
            if (isset($indexById[$memberId])) {
                $memberIndexes[] = $indexById[$memberId];
            }
        }

        $items[] = [
            'name'    => $item['name'],
            'price'   => $item['price'],
            'qty'     => $item['qty'],
            'members' => $memberIndexes,
        ];
    }

    return [
        'members'         => $members,
        'items'           => $items,
        'tax_percent'     => (float) $bill['session']['tax_percent'],
        'service_percent' => (float) $bill['session']['service_percent'],
    ];
}

/**
 * Menyimpan sesi pembagian baru dan mengembalikan kode sesi.
 *
 * @param array{members: array<int,string>, items: array<int, array{name:string,price:int,qty:int,members:array<int,int>}>, tax_percent: float, service_percent: float} $data
 */
function save_bill(PDO $pdo, array $data): string
{
    $pdo->beginTransaction();

    try {
        $code = generate_session_code($pdo);

        $sessionStmt = $pdo->prepare(
            'INSERT INTO bill_sessions (code, tax_percent, service_percent) VALUES (?, ?, ?)'
        );
        $sessionStmt->execute([
            $code,
            round((float) $data['tax_percent'], 2),
            round((float) $data['service_percent'], 2),
        ]);
        $sessionId = (int) $pdo->lastInsertId();

        $memberStmt = $pdo->prepare(
            'INSERT INTO members (session_id, name, sort_order) VALUES (?, ?, ?)'
        );
        $memberIds = [];

        foreach ($data['members'] as $index => $name) {
            $memberStmt->execute([$sessionId, $name, $index + 1]);
            $memberIds[$index] = (int) $pdo->lastInsertId();
        }

        $itemStmt = $pdo->prepare(
            'INSERT INTO items (session_id, name, price, quantity, sort_order) VALUES (?, ?, ?, ?, ?)'
        );
        $linkStmt = $pdo->prepare(
            'INSERT INTO item_members (item_id, member_id) VALUES (?, ?)'
        );

        foreach ($data['items'] as $index => $item) {
            $itemStmt->execute([
                $sessionId,
                $item['name'],
                $item['price'],
                $item['qty'],
                $index + 1,
            ]);
            $itemId = (int) $pdo->lastInsertId();

            foreach ($item['members'] as $memberIndex) {
                if (isset($memberIds[$memberIndex])) {
                    $linkStmt->execute([$itemId, $memberIds[$memberIndex]]);
                }
            }
        }

        $pdo->commit();

        return $code;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function generate_session_code(PDO $pdo): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    do {
        $code = '';
        for ($i = 0; $i < 8; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
    } while (find_session_by_code($pdo, $code) !== null);

    return $code;
}
