<?php
// login.php — หน้าเข้าสู่ระบบ
session_start();

// ถ้า login อยู่แล้ว ให้ไปหน้าหลักเลย
if (!empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 My Library — เข้าสู่ระบบ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Mitr', sans-serif !important; }

        body {
            background-color: #fefce8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* วงกลมประดับ */
        body::before {
            content: '';
            position: fixed;
            top: -120px; right: -120px;
            width: 420px; height: 420px;
            background: radial-gradient(circle, #fde68a60 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -100px; left: -100px;
            width: 360px; height: 360px;
            background: radial-gradient(circle, #fcd34d40 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        /* หนังสือลอย */
        .float-book {
            position: fixed;
            font-size: 1.8rem;
            opacity: 0.07;
            pointer-events: none;
            animation: floatUp linear infinite;
        }
        @keyframes floatUp {
            0%   { transform: translateY(110vh) rotate(-10deg); opacity: 0; }
            10%  { opacity: 0.07; }
            90%  { opacity: 0.07; }
            100% { transform: translateY(-80px) rotate(15deg); opacity: 0; }
        }

        /* การ์ดล็อคอิน */
        .login-card {
            background: white;
            border: 2px solid #fde68a;
            border-radius: 28px;
            padding: 44px 40px 36px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(180,120,0,0.13);
            position: relative;
            z-index: 1;
            animation: slideUp 0.45s cubic-bezier(.22,.68,0,1.2);
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(36px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .input-field {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #fde68a;
            border-radius: 12px;
            outline: none;
            font-size: 15px;
            color: #854d0e;
            background: #fffbeb;
            transition: border-color 0.2s, box-shadow 0.2s;
            margin-bottom: 0;
        }
        .input-field:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px #fde68a55;
        }
        .input-field::placeholder { color: #d97706; opacity: 0.5; }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: #b45309;
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
            box-shadow: 0 4px 14px rgba(180,83,9,0.3);
        }
        .btn-login:hover  { background: #92400e; box-shadow: 0 6px 18px rgba(146,64,14,0.35); }
        .btn-login:active { transform: scale(0.98); }
        .btn-login:disabled { background: #d97706; opacity: 0.6; cursor: not-allowed; }

        .error-box {
            background: #fef2f2;
            border: 1.5px solid #fca5a5;
            color: #dc2626;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            display: none;
            animation: shake 0.35s ease;
        }
        .error-box.show { display: flex; align-items: center; gap: 8px; }
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            20%,60% { transform: translateX(-6px); }
            40%,80% { transform: translateX(6px); }
        }

        .pw-wrap { position: relative; }
        .pw-toggle {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            cursor: pointer; color: #d97706;
            font-size: 18px; user-select: none;
            background: none; border: none; padding: 0;
            line-height: 1;
        }
        .pw-toggle:hover { color: #b45309; }

        label.field-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #92400e;
            margin-bottom: 6px;
        }
    </style>
</head>
<body>

<!-- หนังสือลอยประดับ -->
<div class="float-book" style="left:8%;  animation-duration:14s; animation-delay:0s;">📚</div>
<div class="float-book" style="left:22%; animation-duration:18s; animation-delay:3s;">📖</div>
<div class="float-book" style="left:40%; animation-duration:12s; animation-delay:6s;">📕</div>
<div class="float-book" style="left:60%; animation-duration:16s; animation-delay:1s;">📗</div>
<div class="float-book" style="left:75%; animation-duration:20s; animation-delay:9s;">📘</div>
<div class="float-book" style="left:88%; animation-duration:15s; animation-delay:4s;">📙</div>

<div class="login-card">

    <!-- Logo -->
    <div class="text-center mb-8">
        <div style="font-size:3.2rem; line-height:1; margin-bottom:10px;">📖</div>
        <h1 style="font-size:1.7rem; font-weight:600; color:#854d0e;">My Library</h1>
        <p style="font-size:13px; color:#d97706; margin-top:4px;">ระบบจัดการห้องสมุด</p>
    </div>

    <!-- Error -->
    <div class="error-box" id="errorBox">
        <span>⚠️</span>
        <span id="errorMsg">ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง</span>
    </div>

    <!-- Form -->
    <div style="margin-top: 16px; display: flex; flex-direction: column; gap: 20px;">

        <div>
            <label class="field-label">👤 ชื่อผู้ใช้</label>
            <input
                type="text"
                id="username"
                class="input-field"
                placeholder="กรอก username"
                autocomplete="username"
                onkeydown="handleKey(event)"
            >
        </div>

        <div>
            <label class="field-label">🔒 รหัสผ่าน</label>
            <div class="pw-wrap">
                <input
                    type="password"
                    id="password"
                    class="input-field"
                    placeholder="กรอก password"
                    autocomplete="current-password"
                    onkeydown="handleKey(event)"
                    style="padding-right: 46px;"
                >
                <button class="pw-toggle" onclick="togglePw()" id="pwToggle" type="button" title="แสดง/ซ่อนรหัสผ่าน">👁️</button>
            </div>
        </div>

        <button class="btn-login" id="loginBtn" onclick="doLogin()">
            เข้าสู่ระบบ
        </button>

    </div>

    <p style="text-align:center; margin-top:20px; font-size:11px; color:#d97706; opacity:0.6;">
        My Library System © <?php echo date('Y'); ?>
    </p>
</div>

<script>
    // ── กด Enter ล็อคอิน ──
    function handleKey(e) {
        if (e.key === 'Enter') doLogin();
    }

    // ── แสดง/ซ่อน password ──
    function togglePw() {
        const pw = document.getElementById('password');
        const btn = document.getElementById('pwToggle');
        if (pw.type === 'password') {
            pw.type = 'text';
            btn.textContent = '🙈';
        } else {
            pw.type = 'password';
            btn.textContent = '👁️';
        }
    }

    // ── แสดง error ──
    function showError(msg) {
        const box = document.getElementById('errorBox');
        document.getElementById('errorMsg').textContent = msg;
        box.classList.add('show');
        setTimeout(() => box.classList.remove('show'), 4000);
    }

    // ── ล็อคอิน ──
    async function doLogin() {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value;
        const btn = document.getElementById('loginBtn');

        if (!username || !password) {
            showError('กรุณากรอก username และ password');
            return;
        }

        btn.disabled = true;
        btn.textContent = 'กำลังตรวจสอบ...';

        try {
            const res = await fetch('auth.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, password })
            });
            const data = await res.json();

            if (data.status === 'success') {
                btn.textContent = '✅ เข้าสู่ระบบสำเร็จ!';
                btn.style.background = '#16a34a';
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 500);
            } else {
                showError(data.msg || 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง');
                btn.disabled = false;
                btn.textContent = 'เข้าสู่ระบบ';
                document.getElementById('password').value = '';
                document.getElementById('password').focus();
            }
        } catch (err) {
            showError('เกิดข้อผิดพลาด กรุณาลองอีกครั้ง');
            btn.disabled = false;
            btn.textContent = 'เข้าสู่ระบบ';
        }
    }

    // โฟกัส username อัตโนมัติ
    document.getElementById('username').focus();
</script>
</body>
</html>