<?php
$page = 'events'; $title = 'Events';
require __DIR__ . '/includes/header.php';
$view = ($_GET['v'] ?? 'upcoming') === 'past' ? 'past' : 'upcoming';
$op = $view === 'past' ? '<' : '>=';
$rows = q("SELECT * FROM lgu_events WHERE status='published' AND event_date $op NOW() ORDER BY event_date " . ($view === 'past' ? 'DESC' : 'ASC'))->fetchAll();
?>
<div class="wrap page-head"><span class="eyebrow">Community</span><h1><span class="grad">Events</span></h1></div>
<section style="padding-top:20px"><div class="wrap">
<div class="toolbar"><a class="btn <?= $view === 'upcoming' ? '' : 'ghost' ?> sm" href="?v=upcoming">Upcoming</a><a class="btn <?= $view === 'past' ? '' : 'ghost' ?> sm" href="?v=past">Past</a></div>
<?php foreach ($rows as $ev): $im = img_url($ev['image']); ?>
<div class="ev glass reveal"><div class="date-badge"><b><?= date('d', strtotime($ev['event_date'])) ?></b><span><?= date('M Y', strtotime($ev['event_date'])) ?></span></div>
<div style="flex:1"><h3><?= e($ev['title']) ?></h3><span class="meta"><?= date('l, g:i A', strtotime($ev['event_date'])) ?> &middot; <?= e($ev['venue']) ?></span><p class="muted"><?= e($ev['description']) ?></p></div>
<?php if ($im): ?><img src="<?= e($im) ?>" alt="" style="width:120px;height:90px;object-fit:cover;border-radius:12px"><?php endif; ?></div>
<?php endforeach; if (!$rows) echo '<p class="muted">No events to show.</p>'; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
