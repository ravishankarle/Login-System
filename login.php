<?php
// login.php — FIXED VERSION
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['user_role'] === 'admin' ? 'admin/dashboard.php' : 'index.php'));
    exit;
}

require_once __DIR__ . '/db.php';   // ← FIXED LINE

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $safe = mysqli_real_escape_string($conn, $email);
        $user = mysqli_fetch_assoc(
            mysqli_query($conn, "SELECT * FROM users WHERE email='$safe' LIMIT 1")
        );
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_role']  = $user['role'];
            $_SESSION['user_email'] = $user['email'];
            header('Location: ' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php'));
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Medicine Expiry System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0a58ca 0%, #0b9e6e 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif; padding: 20px;
        }
        .login-wrap {
            background: #fff; border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            width: 100%; max-width: 420px; overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #0a58ca, #0b6fa4);
            padding: 32px 36px 28px; text-align: center; color: #fff;
        }
        .login-header .icon-wrap {
            width: 66px; height: 66px; background: rgba(255,255,255,0.2);
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; margin: 0 auto 14px; font-size: 2rem;
        }
        .login-header h1 { font-size: 1.4rem; font-weight: 700; margin-bottom: 4px; }
        .login-header p  { font-size: 0.84rem; opacity: 0.85; }
        .login-body { padding: 30px 36px 28px; }
        .role-tabs { display: flex; gap: 8px; margin-bottom: 22px; }
        .role-tab {
            flex: 1; padding: 10px 8px; border: 2px solid #d0d8ee;
            border-radius: 9px; text-align: center; cursor: pointer;
            font-size: 0.84rem; font-weight: 600; color: #6c7a8d;
            transition: all 0.2s; user-select: none;
        }
        .role-tab.active { border-color: #0a58ca; background: #dbeafe; color: #0a58ca; }
        .role-tab i { display: block; font-size: 1.5rem; margin-bottom: 4px; }
        .field { margin-bottom: 18px; }
        .field label {
            display: block; font-size: 0.85rem; font-weight: 600;
            color: #1e2d45; margin-bottom: 7px;
        }
        .input-wrap { position: relative; }
        .input-wrap .ico {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%); color: #8a9ab5; pointer-events: none;
        }
        .input-wrap input {
            width: 100%; padding: 12px 42px 12px 40px;
            border: 1.5px solid #d0d8ee; border-radius: 9px;
            font-size: 0.92rem; color: #1e2d45; background: #f7f9fd;
            transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        }
        .input-wrap input:focus {
            border-color: #0a58ca;
            box-shadow: 0 0 0 3px rgba(10,88,202,0.1);
            background: #fff;
        }
        .toggle-pw {
            position: absolute; right: 13px; top: 50%;
            transform: translateY(-50%); cursor: pointer;
            color: #8a9ab5; font-size: 1rem;
        }
        .toggle-pw:hover { color: #0a58ca; }
        .err {
            background: #fff0f0; border: 1.5px solid #ffb3b3;
            color: #b02a37; border-radius: 8px;
            padding: 11px 14px; font-size: 0.86rem;
            margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
        }
        .success-msg {
            background: #f0fdf5; border: 1.5px solid #a7f3d0;
            color: #07835c; border-radius: 8px;
            padding: 11px 14px; font-size: 0.86rem;
            margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
        }
        .btn-login {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #0a58ca, #0b6fa4);
            color: #fff; border: none; border-radius: 9px;
            font-size: 0.95rem; font-weight: 700; cursor: pointer;
            transition: transform 0.15s, box-shadow 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(10,88,202,0.3);
        }
        .login-foot {
            text-align: center; margin-top: 18px;
            font-size: 0.83rem; color: #8a9ab5;
        }
        .login-foot a { color: #0a58ca; font-weight: 600; text-decoration: none; }
        .login-foot a:hover { text-decoration: underline; }
        .shop-strip {
            background: #f0f4f9; padding: 12px 36px;
            text-align: center; font-size: 0.79rem; color: #6c7a8d;
            border-top: 1px solid #e5e9f0;
        }

        /* Demo credentials box */
        .demo-box {
            background: #fffbec; border: 1.5px solid #e6a817;
            border-radius: 8px; padding: 10px 14px;
            font-size: 0.82rem; color: #7a5800; margin-bottom: 16px;
        }
        .demo-box b { color: #0a58ca; cursor: pointer; text-decoration: underline; }
    </style>
</head>
<body>
<div class="login-wrap">

    <div class="login-header">
        <div class="icon-wrap"><i class="bi bi-capsule-pill"></i></div>
        <h1>Medicine Expiry System</h1>
        <p>New Keshri Medical — Ishadhi Bazar</p>
    </div>

    <div class="login-body">

        <!-- Role Tabs (visual only) -->
        <div class="role-tabs">
            <div class="role-tab active" id="tab-user" onclick="setTab('user')">
                <i class="bi bi-person-fill"></i> User Login
            </div>
            <div class="role-tab" id="tab-admin" onclick="setTab('admin')">
                <i class="bi bi-shield-lock-fill"></i> Admin Login
            </div>
        </div>

        <?php if ($error): ?>
        <div class="err">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
        <div class="success-msg">
            <i class="bi bi-check-circle-fill"></i>
            Account created successfully! Please login.
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['err']) && $_GET['err'] === 'access'): ?>
        <div class="err">
            <i class="bi bi-shield-x"></i>
            Access denied. Admin login required.
        </div>
        <?php endif; ?>

        <!-- Default admin credentials hint -->
        <div class="demo-box" id="admin-hint" style="display:none;">
            <i class="bi bi-key-fill"></i> Default Admin —
            Email: <b onclick="fillAdmin()">admin@keshri.com</b> |
            Password: <b onclick="fillAdmin()">Admin@123</b>
            <span style="float:right;cursor:pointer;color:#aaa" onclick="this.parentElement.style.display='none'">✕</span>
        </div>

        <form method="POST" id="loginForm">
            <div class="field">
                <label>Email Address</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope-fill ico"></i>
                    <input type="email" name="email" id="email-inp"
                           placeholder="Enter your email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock-fill ico"></i>
                    <input type="password" name="password" id="pw-inp"
                           placeholder="Enter your password" required>
                    <i class="bi bi-eye-fill toggle-pw" id="pw-eye" onclick="togglePw()"></i>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </form>

        <div class="login-foot">
            New user? <a href="register.php">Create Account</a>
        </div>
    </div>

    <div class="shop-strip">
        🏥 <b style="color:#0a58ca">New Keshri Medical</b> — Best Medicine Shop of Ishadhi Bazar
    </div>
</div>

<script>
function togglePw() {
    const inp = document.getElementById('pw-inp');
    const eye = document.getElementById('pw-eye');
    if (inp.type === 'password') {
        inp.type = 'text';
        eye.className = 'bi bi-eye-slash-fill toggle-pw';
    } else {
        inp.type = 'password';
        eye.className = 'bi bi-eye-fill toggle-pw';
    }
}
function setTab(role) {
    document.getElementById('tab-user').classList.toggle('active',  role === 'user');
    document.getElementById('tab-admin').classList.toggle('active', role === 'admin');
    document.getElementById('admin-hint').style.display = role === 'admin' ? 'block' : 'none';
}
function fillAdmin() {
    document.getElementById('email-inp').value = 'admin@keshri.com';
    document.getElementById('pw-inp').value    = 'Admin@123';
}
</script>
</body>
</html>