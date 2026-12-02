<?php
require_once __DIR__ . '/../includes/config.php';
$hasUsers = (int)q('SELECT COUNT(*) FROM lgu_users')->fetchColumn() > 0;
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
    if (!$hasUsers) {
        $fn = trim($_POST['full_name'] ?? '');
        if ($u === '' || $fn === '' || strlen($p) < 8) $err = 'Fill all fields. Password must be at least 8 characters.';
        else {
            q('INSERT INTO lgu_users (username, full_name, password, role) VALUES (?,?,?,?)', [$u, $fn, password_hash($p, PASSWORD_DEFAULT), 'admin']);
            flash('Admin account created. Please log in.'); redirect('login.php');
        }
    } else {
        $_SESSION['tries'] = $_SESSION['tries'] ?? 0;
        if ($_SESSION['tries'] >= 5 && time() - ($_SESSION['try_t'] ?? 0) < 300) $err = 'Too many attempts. Wait 5 minutes.';
        else {
            $row = q('SELECT * FROM lgu_users WHERE username=?', [$u])->fetch();
            if ($row && password_verify($p, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['uid'] = $row['id']; $_SESSION['uname'] = $row['username']; $_SESSION['role'] = $row['role']; $_SESSION['tries'] = 0;
                redirect('index.php');
            }
            $_SESSION['tries']++; $_SESSION['try_t'] = time(); $err = 'Invalid username or password.';
        }
    }
}
?><!DOCTYPE html><html lang="en" data-theme="dark"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Staff Login</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css"></head><body>
<div class="bg-orbs"><span></span><span></span><span></span></div>
<div style="min-height:100vh;display:grid;place-items:center;padding:20px"><div class="panel glass" style="width:100%;max-width:400px">
<div class="brand" style="margin-bottom:14px"><span class="logo">M</span><span><?= $hasUsers ? 'Staff Login' : 'Create first admin' ?></span></div>
<?php if ($f = flash()): ?><div class="alert ok"><?= e($f[0]) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<?php if (!$hasUsers): ?><label>Full name</label><input name="full_name" required><?php endif; ?>
<label>Username</label><input name="username" required autofocus>
<label>Password</label><input type="password" name="password" required><br>
<button class="btn" style="width:100%"><?= $hasUsers ? 'Sign in' : 'Create admin' ?></button></form>
<p class="meta" style="margin-top:14px"><a href="<?= BASE_URL ?>/index.php">&larr; Back to site</a></p>
</div></div></body></html>
