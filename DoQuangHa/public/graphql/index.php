<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'errors' => [
            ['message' => 'Method Not Allowed. Use POST.']
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
$query = isset($payload['query']) ? (string)$payload['query'] : '';

$products = [
    [
        'id' => 1,
        'name' => 'DoQuangHa_AoThunBasic',
        'price' => 199000,
        'description' => 'Áo thun basic cotton 100%',
        'url_key' => 'doquangha-aothunbasic',
        'created_at' => '2026-04-03T09:00:00+07:00'
    ],
    [
        'id' => 2,
        'name' => 'DoQuangHa_QuanJeanSlim',
        'price' => 499000,
        'description' => 'Quần jean form slim co giãn',
        'url_key' => 'doquangha-quanjeanslim',
        'created_at' => '2026-04-03T10:00:00+07:00'
    ],
    [
        'id' => 3,
        'name' => 'DoQuangHa_AoKhoacDenim',
        'price' => 699000,
        'description' => 'Áo khoác denim trẻ trung',
        'url_key' => 'doquangha-aokhoacdenim',
        'created_at' => '2026-04-03T11:00:00+07:00'
    ],
    [
        'id' => 4,
        'name' => 'DoQuangHa_GiaySneaker',
        'price' => 850000,
        'description' => 'Giày sneaker phối màu',
        'url_key' => 'doquangha-giaysneaker',
        'created_at' => '2026-04-03T12:00:00+07:00'
    ],
    [
        'id' => 5,
        'name' => 'DoQuangHa_BaloCanvas',
        'price' => 320000,
        'description' => 'Balo canvas chống thấm nhẹ',
        'url_key' => 'doquangha-balocanvas',
        'created_at' => '2026-04-03T13:00:00+07:00'
    ],
];

if (strpos($query, '__typename') !== false) {
    echo json_encode(['data' => ['__typename' => 'Query']], JSON_UNESCAPED_UNICODE);
    exit;
}

if (strpos($query, 'products') !== false) {
    echo json_encode([
        'data' => [
            'products' => $products
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (strpos($query, 'categories') !== false) {
    echo json_encode([
        'data' => [
            'categories' => [
                ['id' => 1, 'name' => 'Áo', 'slug' => 'ao'],
                ['id' => 2, 'name' => 'Quần', 'slug' => 'quan'],
                ['id' => 3, 'name' => 'Phụ kiện', 'slug' => 'phu-kien']
            ]
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'errors' => [
        ['message' => 'Unsupported query in mock GraphQL endpoint.']
    ]
], JSON_UNESCAPED_UNICODE);
