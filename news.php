<?php
$page = 'news'; $title = 'News';
require __DIR__ . '/includes/header.php';
$s = trim($_GET['s'] ?? ''); $cat = trim($_GET['cat'] ?? ''); $pg = max(1, (int)($_GET['p'] ?? 1)); $per = 9;
$where = ["status='published'"]; $p = [];
if ($s !== '') { $where[] = '(title LIKE ? OR summary LIKE ? OR body LIKE ?)'; array_push($p, "%$s%", "%$s%", "%$s%"); }
if ($cat !== '') { $where[] = 'category = ?'; $p[] = $cat; }
$w = implode(' AND ', $where);
$total = (int)q("SELECT COUNT(*) FROM lgu_news WHERE $w", $p)->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$rows = q("SELECT * FROM lgu_news WHERE $w ORDER BY published_at DESC, id DESC LIMIT $per OFFSET " . (($pg - 1) * $per), $p)->fetchAll();
$cats = q("SELECT DISTINCT category FROM lgu_news WHERE status='published' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>
<div class="wrap page-head"><span class="eyebrow">Stay informed</span><h1><span class="grad">News</span></h1></div>
<section style="padding-top:20px"><div class="wrap">
<form class="toolbar" method="get"><input name="s" placeholder="Search news..." value="<?= e($s) ?>">
<select name="cat"><option value="">All categories</option><?php foreach ($cats as $c): ?><option <?= $c === $cat ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select><button class="btn">Filter</button></form>
<div class="grid"><?php foreach ($rows as $n): $im = img_url($n['image']); ?>
<article class="card glass reveal"><div class="cover" <?= $im ? 'style="background-image:url(\'' . e($im) . '\')"' : '' ?>><?= $im ? '' : '&#128240;' ?></div>
<div class="body"><span class="tag"><?= e($n['category']) ?></span><h3><a href="news_detail.php?id=<?= (int)$n['id'] ?>"><?= e($n['title']) ?></a></h3>
<p class="muted"><?= e($n['summary']) ?></p><span class="meta"><?= fmt_date($n['published_at']) ?> &middot; <?= (int)$n['views'] ?> views</span></div></article>
<?php endforeach; if (!$rows) echo '<p class="muted">No news found.</p>'; ?></div>
<?php if ($pages > 1): ?><div class="pager"><?php for ($i = 1; $i <= $pages; $i++): $qs = http_build_query(['s' => $s, 'cat' => $cat, 'p' => $i]); echo $i === $pg ? "<span class='cur'>$i</span>" : "<a href='?$qs'>$i</a>"; endfor; ?></div><?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
