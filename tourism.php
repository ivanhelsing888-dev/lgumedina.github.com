<?php
$page = 'tourism'; $title = 'Tourism';
require __DIR__ . '/includes/header.php';
$cat = trim($_GET['cat'] ?? '');
$rows = $cat !== '' ? q("SELECT * FROM lgu_tourism WHERE status='published' AND category=? ORDER BY name", [$cat])->fetchAll() : q("SELECT * FROM lgu_tourism WHERE status='published' ORDER BY name")->fetchAll();
$cats = q("SELECT DISTINCT category FROM lgu_tourism WHERE status='published' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>
<div class="wrap page-head"><span class="eyebrow">Discover</span><h1><span class="grad">Tourism</span></h1></div>
<section style="padding-top:20px"><div class="wrap">
<div class="toolbar"><a class="btn <?= $cat === '' ? '' : 'ghost' ?> sm" href="tourism.php">All</a><?php foreach ($cats as $c): ?><a class="btn <?= $c === $cat ? '' : 'ghost' ?> sm" href="?cat=<?= urlencode($c) ?>"><?= e($c) ?></a><?php endforeach; ?></div>
<div class="grid"><?php foreach ($rows as $s): $im = img_url($s['image']); ?>
<div class="card glass reveal"><div class="cover" <?= $im ? 'style="background-image:url(\'' . e($im) . '\')"' : '' ?>><?= $im ? '' : '&#127796;' ?></div>
<div class="body"><span class="tag"><?= e($s['category']) ?></span><h3><?= e($s['name']) ?></h3><p class="muted"><?= e($s['description']) ?></p>
<span class="meta">&#128205; <?= e($s['location']) ?></span><?php if ($s['tips']): ?><span class="meta">&#128161; <?= e($s['tips']) ?></span><?php endif; ?></div></div>
<?php endforeach; if (!$rows) echo '<p class="muted">Nothing listed yet.</p>'; ?></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
