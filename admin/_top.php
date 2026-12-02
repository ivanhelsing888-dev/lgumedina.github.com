<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();
$cfg = require __DIR__ . '/config_crud.php';
$cur = $_GET['t'] ?? ($adminPage ?? '');
?><!DOCTYPE html><html lang="en" data-theme="dark"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin | <?= e(setting('site_name')) ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<script>document.documentElement.dataset.theme = localStorage.getItem('theme') || 'dark';</script></head>
<body><div class="bg-orbs" aria-hidden="true"><span></span><span></span><span></span></div>
<div class="admin"><aside class="side glass">
  <div class="brand" style="margin-bottom:18px"><span class="logo">M</span><span>Admin</span></div>
  <a href="index.php" class="<?= $cur === 'home' ? 'active' : '' ?>">Overview</a>
  <?php foreach ($cfg as $mk => $mc): if (!empty($mc['admin_only']) && ($_SESSION['role'] ?? '') !== 'admin') continue; ?>
    <a href="crud.php?t=<?= $mk ?>" class="<?= $cur === $mk ? 'active' : '' ?>"><?= e($mc['label']) ?></a>
  <?php endforeach; ?>
  <a href="settings.php" class="<?= $cur === 'settings' ? 'active' : '' ?>">Site Settings</a>
  <hr style="border:0;border-top:1px solid var(--line);margin:12px 0">
  <a href="<?= BASE_URL ?>/index.php" target="_blank">View site &nearr;</a>
  <a href="logout.php">Logout (<?= e($_SESSION['uname'] ?? '') ?>)</a>
</aside><div class="content">
<?php if ($fl = flash()): ?><div class="alert <?= $fl[1] === 'err' ? 'err' : 'ok' ?>"><?= e($fl[0]) ?></div><?php endif; ?>
