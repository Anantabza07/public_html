<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

if (!file_exists(FILE_BORROW)) {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }
    file_put_contents(FILE_BORROW, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$content = file_get_contents(FILE_BORROW);
$data = json_decode($content, true);
if (!$data) $data = [];


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $filter = $_GET['filter'] ?? 'all';

    if ($filter === 'borrowed') {
        $data = array_filter($data, fn($r) => $r['return_date'] === '');
    } elseif ($filter === 'returned') {
        $data = array_filter($data, fn($r) => $r['return_date'] !== '');
    }

    echo json_encode(array_values($data), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode(file_get_contents('php://input'), true);

    if (!$payload) {
        echo json_encode(['status' => 'error', 'msg' => 'Invalid JSON']);
        exit;
    }


    if ($payload['action'] === 'borrow') {
        $data[] = [
            'record_id' => 'R' . date('YmdHis') . rand(10,99),
            'book_id' => $payload['book_id'],
            'book_title' => $payload['book_title'],
            'borrow_date' => date('Y-m-d H:i:s'),
            'return_date' => '',
            'borrower' => $payload['borrower']
        ];
    }


    if ($payload['action'] === 'return') {
        foreach ($data as &$r) {
            if ($r['book_id'] == $payload['book_id'] && $r['return_date'] === '') {
                $r['return_date'] = date('Y-m-d H:i:s');
                break;
            }
        }
        unset($r);
    }

    file_put_contents(FILE_BORROW, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo json_encode(['status' => 'success']);
}