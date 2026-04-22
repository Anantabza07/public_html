<?php
// Books_data.php — จัดการข้อมูลหนังสือ

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: no-store, no-cache, must-revalidate');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

session_start();

if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'msg' => 'Unauthorized']);
    exit;
}

if (!file_exists(FILE_BOOKS)) {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }
    file_put_contents(FILE_BOOKS, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$content = file_get_contents(FILE_BOOKS);
$data    = json_decode($content, true);
if (!is_array($data)) $data = [];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');

    if (!$json) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'msg' => 'No data']);
        exit;
    }

    $decoded = json_decode($json, true);

    if (!is_array($decoded)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'msg' => 'Invalid JSON or not an array']);
        exit;
    }

    // ป้องกัน array ว่างมาลบข้อมูลทั้งหมด
    if (count($decoded) === 0 && count($data) > 0) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'msg' => 'Refusing to overwrite existing data with empty array']);
        exit;
    }

    // บันทึกตรงๆ ไม่ผ่าน sanitize เพื่อไม่ให้ข้อมูลหาย
    file_put_contents(FILE_BOOKS, json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    echo json_encode(['status' => 'success']);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'msg' => 'Method Not Allowed']);