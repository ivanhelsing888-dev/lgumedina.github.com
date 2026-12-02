<?php
require_once __DIR__ . '/includes/config.php';
$id = (int)($_GET['id'] ?? 0);
$n = q("SELECT * FROM lgu_news WHERE id=? AND status='published'", [$id])->fetch();
if (!$n) { http_response_code(404); }
else q('UPDATE lgu_news SET views = views + 1 WHERE id=?', [$id]);
$page = 'news'; $title = $n['title'] ?? 'Not found';
require __DIR__ . '/includes/header.php';
if (!$n) { echo '<div class="wrap page-head"><h1>Article not found</h1><a href="news.php">Back to news</a></div>'; require __DIR__ . '/includes/footer.php'; exit; }
$rel = q("SELECT id,title,published_at FROM lgu_news WHERE status='published' AND id<>? ORDER BY (category=?) DESC, published_at DESC LIMIT 3", [$id, $n['category']])->fetchAll();
$im = img_url($n['image']);
?>
<section><div class="wrap article">
  <a href="news.php">&larr; All news</a>
  <div style="margin:16px 0"><span class="tag"><?= e($n['category']) ?></span></div>
  <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);line-height:1.2"><?= e($n['title']) ?></h1>
  <p class="meta" style="margin:10px 0 24px"><?= fmt_date($n['published_at'], 'F j, Y') ?> &middot; <?= (int)$n['views'] + 1 ?> views</p>
  <?php if ($im): ?><div class="cover" style="background-image:url('<?= e($im) ?>')"></div><?php endif; ?>
  <?= paragraphs($n['body']) ?>
  <?php if ($rel): ?><h3 style="margin-top:40px">Related</h3><?php foreach ($rel as $r): ?><p><a href="news_detail.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a> <span class="meta"><?= fmt_date($r['published_at']) ?></span></p><?php endforeach; endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
