<?php
require dirname(__DIR__) . '/includes/functions.php';

$tests = [];

function run_case($id, $path, $nodes, $desc, $input, $expected_desc, $fn) {
    $result = $fn();
    return [
        'id' => $id,
        'path' => $path,
        'nodes' => $nodes,
        'desc' => $desc,
        'input' => $input,
        'expected_desc' => $expected_desc,
        'actual' => $result,
    ];
}

$cases = [];

// P1
$r = compute_split([], [], 10, 5);
$cases[] = [
    'id' => 'TC-01',
    'path' => 'P1',
    'nodes' => 'N1->N2(F)->N14->N15->N16(F)->N18',
    'condition' => 'Daftar anggota kosong, daftar item kosong. Loop item dan loop hasil anggota tidak dijalankan.',
    'input' => 'members=[], items=[], tax=10, service=5',
    'expected' => 'subtotal=0, tax=0, service=0, total=0, member_count=0, item_count=0',
    'actual' => "subtotal={$r['subtotal']}, tax={$r['tax']}, service={$r['service']}, total={$r['total']}, member_count={$r['member_count']}, item_count={$r['item_count']}",
    'branches' => 'N2:False (items habis/kosong), N16:False (members habis/kosong)',
    'pass' => ($r['subtotal']===0 && $r['tax']===0 && $r['service']===0 && $r['total']===0 && $r['member_count']===0 && $r['item_count']===0),
];

// P2
$r = compute_split([1 => 'Andi'], [], 10, 5);
$m = $r['members'][0];
$cases[] = [
    'id' => 'TC-02',
    'path' => 'P2',
    'nodes' => 'N1->N2(F)->N14->N15->N16(T)->N17->N16(F)->N18',
    'condition' => 'Satu anggota, tanpa item. Loop item tidak dijalankan, loop hasil anggota dijalankan sekali.',
    'input' => "members=[1=>'Andi'], items=[], tax=10, service=5",
    'expected' => 'member_count=1, total=0, tax=0, service=0; anggota Andi subtotal=0 total=0',
    'actual' => "member_count={$r['member_count']}, total={$r['total']}, tax={$r['tax']}, service={$r['service']}; Andi subtotal={$m['subtotal']} total={$m['total']}",
    'branches' => 'N2:False, N16:True lalu False',
    'pass' => ($r['member_count']===1 && $r['total']===0 && $m['name']==='Andi' && $m['subtotal']===0 && $m['tax']===0 && $m['service']===0 && $m['total']===0),
];

// P3
$r = compute_split([1 => 'Andi'], [
    ['name' => 'Nasi Goreng', 'price' => 25000, 'qty' => 1, 'members' => []],
], 10, 5);
$m = $r['members'][0];
$cases[] = [
    'id' => 'TC-03',
    'path' => 'P3',
    'nodes' => 'N1->N2(T)->N3->N4(F)->N7->N8(T)->N9->N2(F)->N14->N15->N16(T)->N17->N16(F)->N18',
    'condition' => 'Satu item tetapi daftar member item kosong. N4 langsung false, item dianggap tidak valid (participants kosong) sehingga di-skip.',
    'input' => "members=[1=>'Andi'], items=[{name:'Nasi Goreng',price:25000,qty:1,members:[]}], tax=10, service=5",
    'expected' => 'item tidak masuk hasil (item_count=0), total=0, Andi total=0',
    'actual' => "item_count={$r['item_count']}, total={$r['total']}; Andi total={$m['total']} items=" . count($m['items']),
    'branches' => 'N2:True lalu False, N4:False, N8:True (invalid/skip), N16:True lalu False',
    'pass' => ($r['item_count']===0 && $r['total']===0 && $m['total']===0 && count($m['items'])===0),
];

// P4
$r = compute_split([], [
    ['name' => 'Nasi Goreng', 'price' => 25000, 'qty' => 1, 'members' => [999]],
], 10, 5);
$cases[] = [
    'id' => 'TC-04',
    'path' => 'P4',
    'nodes' => 'N1->N2(T)->N3->N4(T)->N5(F)->N4(F)->N7->N8(T)->N9->N2(F)->N14->N15->N16(F)->N18',
    'condition' => 'Satu item dengan member key tidak valid (999) pada daftar anggota kosong. N5 false karena key tidak ada di members, item di-skip.',
    'input' => "members=[], items=[{name:'Nasi Goreng',price:25000,qty:1,members:[999]}], tax=10, service=5",
    'expected' => 'item_count=0, member_count=0, total=0',
    'actual' => "item_count={$r['item_count']}, member_count={$r['member_count']}, total={$r['total']}",
    'branches' => 'N2:True lalu False, N4:True lalu False, N5:False, N8:True (invalid/skip), N16:False',
    'pass' => ($r['item_count']===0 && $r['member_count']===0 && $r['total']===0),
];

// P5
$r = compute_split([1 => 'Andi'], [
    ['name' => 'Nasi Goreng', 'price' => 25000, 'qty' => 2, 'members' => [1]],
], 10, 5);
$m = $r['members'][0];
$it = $m['items'][0];
$cases[] = [
    'id' => 'TC-05',
    'path' => 'P5',
    'nodes' => 'N1->N2(T)->N3->N4(T)->N5(T)->N6->N4(F)->N7->N8(F)->N10->N11(T)->N12->N11(F)->N13->N2(F)->N14->N15->N16(T)->N17->N16(F)->N18',
    'condition' => 'Satu anggota, satu item valid (nama ada, qty>=1, harga>0, participant valid). Item diproses normal, share dihitung, hasil anggota dihitung.',
    'input' => "members=[1=>'Andi'], items=[{name:'Nasi Goreng',price:25000,qty:2,members:[1]}], tax=10, service=5",
    'expected' => 'subtotal=50000, tax=5000, service=2500, total=57500; Andi sub=50000 tax=5000 svc=2500 total=57500 share=50000',
    'actual' => "subtotal={$r['subtotal']}, tax={$r['tax']}, service={$r['service']}, total={$r['total']}; Andi sub={$m['subtotal']} tax={$m['tax']} svc={$m['service']} total={$m['total']} share={$it['share']}",
    'branches' => 'N2:True lalu False, N4:True lalu False, N5:True, N8:False (valid), N11:True lalu False, N16:True lalu False',
    'pass' => ($r['subtotal']===50000 && $r['tax']===5000 && $r['service']===2500 && $r['total']===57500 && $m['subtotal']===50000 && $m['tax']===5000 && $m['service']===2500 && $m['total']===57500 && $it['share']===50000),
];

// P6
$r = compute_split([1 => 'Andi'], [
    ['name' => '', 'price' => 25000, 'qty' => 1, 'members' => [1]],
], 10, 5);
$m = $r['members'][0];
$cases[] = [
    'id' => 'TC-06',
    'path' => 'P6',
    'nodes' => 'N1->N2(T)->N3->N4(T)->N5(T)->N6->N4(F)->N7->N8(T)->N9->N2(F)->N14->N15->N16(T)->N17->N16(F)->N18',
    'condition' => 'Satu item dengan participant valid tetapi nama kosong. N5 true (key diterima), namun N8 true karena nama kosong sehingga item di-skip.',
    'input' => "members=[1=>'Andi'], items=[{name:'',price:25000,qty:1,members:[1]}], tax=10, service=5",
    'expected' => 'item_count=0, total=0, Andi total=0 (item tidak dihitung)',
    'actual' => "item_count={$r['item_count']}, total={$r['total']}; Andi total={$m['total']} items=" . count($m['items']),
    'branches' => 'N2:True lalu False, N4:True lalu False, N5:True, N8:True (invalid nama kosong), N16:True lalu False',
    'pass' => ($r['item_count']===0 && $r['total']===0 && $m['total']===0),
];

// P7
$r = compute_split([1 => 'Andi', 2 => 'Budi'], [
    ['name' => '', 'price' => 5000, 'qty' => 1, 'members' => []], // invalid
    ['name' => 'Mie Ayam', 'price' => 30000, 'qty' => 1, 'members' => [999, 1, 1, 2]], // valid with mixed keys
], 10, 0);
$a = $r['members'][0];
$b = $r['members'][1];
$cases[] = [
    'id' => 'TC-07',
    'path' => 'P7',
    'nodes' => 'N1->N2(T)->N3->N4(F)->N7->N8(T)->N9->N2(T)->N3->N4(T)->N5(F)->N4(T)->N5(T)->N6->N4(T)->N5(F)->N4(T)->N5(T)->N6(tidak duplikat karena sudah ada?)->N4(F)->N7->N8(F)->N10->N11(T)->N12->N11(T)->N12->N11(F)->N13->N2(F)->N14->N15->N16(T)->N17->N16(T)->N17->N16(F)->N18',
    'condition' => 'Dua item: item pertama invalid (skip), item kedua valid dengan key campuran (999 invalid, 1 valid, 1 duplikat, 2 valid). Dua anggota menerima share. Menguji iterasi N2 dua kali, N5 false/true, dan N11 dua kali.',
    'input' => "members=[1=>'Andi',2=>'Budi'], items=[{name:'',price:5000,qty:1,members:[]}, {name:'Mie Ayam',price:30000,qty:1,members:[999,1,1,2]}], tax=10, service=0",
    'expected' => 'item_count=1, subtotal=30000, tax=3000, total=33000; Andi sub=15000 tax=1500 total=16500; Budi sub=15000 tax=1500 total=16500',
    'actual' => "item_count={$r['item_count']}, subtotal={$r['subtotal']}, tax={$r['tax']}, total={$r['total']}; Andi sub={$a['subtotal']} tax={$a['tax']} total={$a['total']}; Budi sub={$b['subtotal']} tax={$b['tax']} total={$b['total']}",
    'branches' => 'N2:True,True,False; N4:False (item1) / True,True,True,True,False (item2); N5:False,True,False(duplikat),True; N8:True lalu False; N11:True,True,False; N16:True,True,False',
    'pass' => ($r['item_count']===1 && $r['subtotal']===30000 && $r['tax']===3000 && $r['total']===33000 && $a['subtotal']===15000 && $a['tax']===1500 && $a['total']===16500 && $b['subtotal']===15000 && $b['tax']===1500 && $b['total']===16500),
];

$pass = 0; $fail = 0;
foreach ($cases as $c) {
    $status = $c['pass'] ? 'PASS' : 'FAIL';
    if ($c['pass']) $pass++; else $fail++;
    echo "[$status] {$c['id']} {$c['path']}\n";
    echo "  Nodes: {$c['nodes']}\n";
    echo "  Input: {$c['input']}\n";
    echo "  Expected: {$c['expected']}\n";
    echo "  Actual: {$c['actual']}\n";
    echo "  Branches: {$c['branches']}\n\n";
}
echo "SUMMARY: PASS=$pass FAIL=$fail TOTAL=" . count($cases) . "\n";

// Save JSON
file_put_contents(dirname(__DIR__) . '/docs/whitebox/hasil_eksekusi_whitebox.json', json_encode($cases, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "JSON saved.\n";
