<?php
$adminPage = 'home';
require __DIR__ . '/_top.php';
$n = fn($sql) => (int)q($sql)->fetchColumn();
$cards = [
  'New feedback' => $n("SELECT COUNT(*) FROM lgu_feedback WHERE status='new'"),
  'Pending bookings' => $n("SELECT COUNT(*) FROM lgu_ihealyou_appointments WHERE status='pending'"),
  'News posts' => $n('SELECT COUNT(*) FROM lgu_news'),
  'Upcoming events' => $n('SELECT COUNT(*) FROM lgu_events WHERE event_date >= NOW()'),
];
$recentFb = q('SELECT * FROM lgu_feedback ORDER BY id DESC LIMIT 5')->fetchAll();
$recentAp = q('SELECT a.*, p.name program FROM lgu_ihealyou_appointments a JOIN lgu_ihealyou_programs p ON p.id=a.program_id ORDER BY a.id DESC LIMIT 5')->fetchAll();
?>
<h1>Overview</h1><p class="muted">Welcome, <?= e($_SESSION['uname']) ?>.</p><br>
<div class="stats"><?php foreach ($cards as $l => $v): ?><div class="stat glass"><b><?= $v ?></b><span><?= e($l) ?></span></div><?php endforeach; ?></div><br>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(380px,1fr))">
<div class="panel glass"><h3>Latest feedback</h3><table><?php foreach ($recentFb as $r): ?><tr><td><?= e($r['category']) ?></td><td><?= e(mb_strimwidth($r['message'], 0, 60, '...')) ?></td><td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td></tr><?php endforeach; ?></table><br><a href="crud.php?t=feedback">View all</a></div>
<div class="panel glass"><h3>Latest bookings</h3><table><?php foreach ($recentAp as $r): ?><tr><td><?= e($r['ref_code']) ?></td><td><?= e($r['full_name']) ?><br><span class="meta"><?= e($r['program']) ?></span></td><td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td></tr><?php endforeach; ?></table><br><a href="crud.php?t=ihealyou_appointments">View all</a></div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
