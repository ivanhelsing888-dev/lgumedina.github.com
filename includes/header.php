<?php
require_once __DIR__ . '/config.php';
$page = $page ?? '';
$nav = ['index' => 'Home', 'about' => 'About', 'charter' => 'Citizens Charter', 'news' => 'News', 'events' => 'Events', 'tourism' => 'Tourism', 'ihealyou' => 'IHEALYOU', 'dashboard' => 'Dashboard', 'feedback' => 'Feedback'];
$ann = q("SELECT message, level FROM lgu_announcements WHERE status='active' ORDER BY id DESC LIMIT 5")->fetchAll();
?><!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(($title ?? '') ? $title . ' | ' : '') . e(setting('site_name')) ?></title>
<meta name="description" content="<?= e(setting('tagline')) ?>">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<script>document.documentElement.dataset.theme = localStorage.getItem('theme') || 'dark';</script>
</head>
<body>
<div class="bg-orbs" aria-hidden="true"><span></span><span></span><span></span></div>
<?php if ($ann): ?>
<div class="ticker"><div class="ticker-track">
<?php foreach (array_merge($ann, $ann) as $a): ?><span class="tk <?= e($a['level']) ?>"><?= e($a['message']) ?></span><?php endforeach; ?>
</div></div>
<?php endif; ?>
<header class="nav glass">
  <a class="brand" href="<?= BASE_URL ?>/index.php"><span class="logo">M</span><span><?= e(setting('site_name')) ?></span></a>
  <button class="burger" id="burger" aria-label="Menu">&#9776;</button>
  <nav id="menu">
    <?php foreach ($nav as $f => $label): ?>
      <a href="<?= BASE_URL ?>/<?= $f ?>.php" class="<?= $page === $f ? 'active' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
    <button class="theme" id="theme" aria-label="Toggle theme">&#9680;</button>
  </nav>
</header>
<main>
