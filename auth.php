<?php
// auth.php — ตรวจสอบ login และจัดการ session

require_once __DIR__ . '/config.php';

// ── Headers ก่อนเสมอ ─────────────────────────────────────
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: no-store, no-cache, must-revalidate');

// ── [BUG FIX #1] OPTIONS preflight ต้องตอบก่อน session_start ──
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

session_start();

// ── Session Timeout 30 นาที ───────────────────────────────
define('SESSION_LIFETIME', 1800);

if (!empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    $lastActivity = $_SESSION['last_activity'] ?? 0;
    if (time() - $lastActivity > SESSION_LIFETIME) {
        // [BUG FIX #2] ลำดับที่ถูกต้อง: unset → destroy → close → start → regenerate
        session_unset();
        session_destroy();
        session_write_close();
        session_start();
        session_regenerate_id(true);
    } else {
        $_SESSION['last_activity'] = time();
    }
}

// ── สร้างไฟล์ users.json ถ้ายังไม่มี ─────────────────────
if (!file_exists(FILE_USERS)) {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }
    $default = [[
        'username'     => 'admin',
        'password'     => password_hash('1234', PASSWORD_BCRYPT),
        'display_name' => 'ผู้ดูแลระบบ',
        'role'         => 'admin'
    ]];
    file_put_contents(FILE_USERS, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// ── GET: เช็ค session ────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        echo json_encode([
            'status'       => 'ok',
            'logged_in'    => true,
            'username'     => $_SESSION['username'] ?? '',
            'display_name' => $_SESSION['display_name'] ?? ''
        ]);
    } else {
        echo json_encode(['status' => 'ok', 'logged_in' => false]);
    }
    exit;
}

// ── POST: ล็อคอิน ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode(file_get_contents('php://input'), true);

    if (empty($payload['username']) || empty($payload['password'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'msg' => 'กรุณากรอก username และ password']);
        exit;
    }

    $inputUser = substr(trim($payload['username']), 0, 100);
    $inputPass = substr($payload['password'], 0, 200);

    $users = json_decode(file_get_contents(FILE_USERS), true);
    if (!is_array($users)) $users = [];

    foreach ($users as $user) {
        if ($user['username'] === $inputUser && password_verify($inputPass, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['logged_in']     = true;
            $_SESSION['username']      = $user['username'];
            $_SESSION['display_name']  = $user['display_name'] ?? $user['username'];
            $_SESSION['role']          = $user['role'] ?? 'user';
            $_SESSION['last_activity'] = time();
            $_SESSION['login_time']    = time();

            echo json_encode([
                'status'       => 'success',
                'username'     => $_SESSION['username'],
                'display_name' => $_SESSION['display_name']
            ]);
            exit;
        }
    }

    http_response_code(401);
    echo json_encode(['status' => 'error', 'msg' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'msg' => 'Method Not Allowed']);