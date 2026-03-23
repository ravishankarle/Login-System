<?php
// register.php — FIXED VERSION
// ✅ Uses require_once __DIR__ . '/db.php' instead of include 'db.php'

if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

require_once __DIR__ . '/db.php';   // ← FIXED LINE

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $safe_email = mysqli_real_escape_string($conn, $email);
        $exists = mysqli_fetch_assoc(
            mysqli_query($conn, "SELECT id FROM users WHERE email='$safe_email' LIMIT 1")
        );
        if ($exists) {
            $error = 'Email already registered. <a href="login.php">Login here</a>';
        } else {
            $safe_name = mysqli_real_escape_string($conn, $name);
            $hashed    = password_hash($password, PASSWORD_DEFAULT);
            $ok = mysqli_query($conn,
                "INSERT INTO users (name, email, password, role)
                 VALUES ('$safe_name', '$safe_email', '$hashed', 'user')");
            if ($ok) {
                header('Location: login.php?registered=1');
                exit;
            } else {
                $error = 'DB Error: ' . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | Medicine Expiry System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0b9e6e 0%, #0a58ca 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif; padding: 20px;
        }
        .wrap {
            background: #fff; border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            width: 100%; max-width: 440px; overflow: hidden;
        }
        .reg-header {
            background: linear-gradient(135deg, #0b9e6e, #07835c);
            padding: 30px 36px 26px; text-align: center; color: #fff;
        }
        .reg-header .icon-wrap {
            width: 62px; height: 62px; background: rgba(255,255,255,0.2);
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; margin: 0 auto 13px; font-size: 1.8rem;
        }
        .reg-header h1 { font-size: 1.35rem; font-weight: 700; margin-bottom: 4px; }
        .reg-header p  { font-size: 0.83rem; opacity: 0.85; }
        .reg-body { padding: 28px 36px 32px; }
        .field { margin-bottom: 17px; }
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
            width: 100%; padding: 12px 14px 12px 40px;
            border: 1.5px solid #d0d8ee; border-radius: 9px;
            font-size: 0.92rem; color: #1e2d45; background: #f7f9fd;
            transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        }
        .input-wrap input:focus {
            border-color: #0b9e6e;
            box-shadow: 0 0 0 3px rgba(11,158,110,0.12);
            background: #fff;
        }
        .err {
            background: #fff0f0; border: 1.5px solid #ffb3b3; color: #b02a37;
            border-radius: 8px; padding: 11px 14px; font-size: 0.86rem;
            margin-bottom: 16px; display: flex; align-items: flex-start; gap: 8px;
        }
        .err a { color: #0a58ca; }
        .info-box {
            background: #f0fdf5; border: 1.5px solid #a7f3d0;
            border-radius: 8px; padding: 10px 14px;
            font-size: 0.82rem; color: #065f46; margin-bottom: 18px;
        }
        .btn-reg {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #0b9e6e, #07835c);
            color: #fff; border: none; border-radius: 9px;
            font-size: 0.95rem; font-weight: 700; cursor: pointer;
            transition: transform 0.15s, box-shadow 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-reg:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(11,158,110,0.35);
        }
        .reg-foot {
            text-align: center; margin-top: 16px;
            font-size: 0.83rem; color: #8a9ab5;
        }
        .reg-foot a { color: #0a58ca; font-weight: 600; text-decoration: none; }
        .reg-foot a:hover { text-decoration: underline; }
        .pw-strength { height: 4px; border-radius: 4px; background: #eee; margin-top: 6px; }
        .pw-strength .fill { height: 100%; border-radius: 4px; transition: width 0.3s, background 0.3s; width: 0; }
        .shop-strip {
            background: #f0f4f9; padding: 11px 36px;
            text-align: center; font-size: 0.79rem; color: #6c7a8d;
            border-top: 1px solid #e5e9f0;
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="reg-header">
        <div class="icon-wrap"><i class="bi bi-person-plus-fill"></i></div>
        <h1>Create Account</h1>
        <p>New Keshri Medical — Ishadhi Bazar</p>
    </div>

    <div class="reg-body">

        <div class="info-box">
            <i class="bi bi-info-circle-fill"></i>
            New accounts are <b>User</b> role by default.
            Admin can upgrade your role anytime.
        </div>

        <?php if ($error): ?>
        <div class="err">
            <i class="bi bi-exclamation-circle-fill" style="margin-top:2px;flex-shrink:0;"></i>
            <span><?= $error ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" id="regForm">
            <div class="field">
                <label>Full Name</label>
                <div class="input-wrap">
                    <i class="bi bi-person-fill ico"></i>
                    <input type="text" name="name"
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                           placeholder="Enter your full name" required>
                </div>
            </div>

            <div class="field">
                <label>Email Address</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope-fill ico"></i>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="you@example.com" required>
                </div>
            </div>

            <div class="field">
                <label>Password <small style="color:#888;font-weight:400">(min 6 characters)</small></label>
                <div class="input-wrap">
                    <i class="bi bi-lock-fill ico"></i>
                    <input type="password" name="password" id="pw1"
                           placeholder="Create a strong password" required
                           oninput="checkStrength(this.value)">
                </div>
                <div class="pw-strength"><div class="fill" id="pw-fill"></div></div>
            </div>

            <div class="field">
                <label>Confirm Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock-check-fill ico"></i>
                    <input type="password" name="confirm" id="pw2"
                           placeholder="Repeat your password" required>
                </div>
            </div>

            <button type="submit" class="btn-reg">
                <i class="bi bi-person-check-fill"></i> Create Account
            </button>
        </form>

        <div class="reg-foot">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>

    <div class="shop-strip">
        🏥 <b style="color:#0a58ca">New Keshri Medical</b> — Best Medicine Shop of Ishadhi Bazar
    </div>
</div>

<script>
function checkStrength(pw) {
    const fill = document.getElementById('pw-fill');
    let s = 0;
    if (pw.length >= 6)           s++;
    if (pw.length >= 10)          s++;
    if (/[A-Z]/.test(pw))         s++;
    if (/[0-9]/.test(pw))         s++;
    if (/[^A-Za-z0-9]/.test(pw))  s++;
    const colors = ['#dc3545','#e6a817','#e6a817','#0b9e6e','#07835c'];
    const widths  = ['20%','40%','60%','80%','100%'];
    fill.style.width      = s > 0 ? widths[s-1] : '0%';
    fill.style.background = s > 0 ? colors[s-1] : '#eee';
}
document.getElementById('regForm').addEventListener('submit', function(e) {
    if (document.getElementById('pw1').value !== document.getElementById('pw2').value) {
        e.preventDefault();
        alert('❌ Passwords do not match!');
        document.getElementById('pw2').focus();
    }
});
</script>
</body>
</html>