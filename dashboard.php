<?php
$page = 'dashboard'; $title = 'Dashboard';
require __DIR__ . '/includes/header.php';
$fbCat = q('SELECT category, COUNT(*) c FROM lgu_feedback GROUP BY category')->fetchAll();
$fbRate = q('SELECT rating, COUNT(*) c FROM lgu_feedback GROUP BY rating ORDER BY rating')->fetchAll();
$appProg = q('SELECT p.name, COUNT(a.id) c FROM lgu_ihealyou_programs p LEFT JOIN lgu_ihealyou_appointments a ON a.program_id=p.id GROUP BY p.id')->fetchAll();
$newsMonth = q("SELECT DATE_FORMAT(published_at,'%Y-%m') m, COUNT(*) c FROM lgu_news WHERE status='published' GROUP BY m ORDER BY m DESC LIMIT 6")->fetchAll();
$avg = q('SELECT ROUND(AVG(rating),1) FROM lgu_feedback')->fetchColumn();
$resolved = q("SELECT COUNT(*) FROM lgu_feedback WHERE status='resolved'")->fetchColumn();
$totalFb = q('SELECT COUNT(*) FROM lgu_feedback')->fetchColumn();
$data = [
  'fbCat' => ['l' => array_column($fbCat, 'category'), 'd' => array_map('intval', array_column($fbCat, 'c'))],
  'fbRate' => ['l' => array_map(fn($r) => $r['rating'] . ' star', $fbRate), 'd' => array_map('intval', array_column($fbRate, 'c'))],
  'app' => ['l' => array_column($appProg, 'name'), 'd' => array_map('intval', array_column($appProg, 'c'))],
  'news' => ['l' => array_reverse(array_column($newsMonth, 'm')), 'd' => array_map('intval', array_reverse(array_column($newsMonth, 'c')))],
];
?>
<div class="wrap page-head"><span class="eyebrow">Transparency</span><h1><span class="grad">Public Dashboard</span></h1><p class="muted">Live statistics from citizen feedback, health bookings and news.</p></div>
<section style="padding-top:20px"><div class="wrap">
<div class="stats" style="margin-bottom:24px">
  <div class="stat glass"><b><?= $avg ?: '0' ?></b><span>Avg. rating / 5</span></div>
  <div class="stat glass"><b data-count="<?= (int)$totalFb ?>">0</b><span>Feedback received</span></div>
  <div class="stat glass"><b data-count="<?= (int)$resolved ?>">0</b><span>Resolved</span></div>
</div>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(340px,1fr))">
  <div class="panel glass"><h4>Feedback by type</h4><canvas id="c1"></canvas></div>
  <div class="panel glass"><h4>Satisfaction ratings</h4><canvas id="c2"></canvas></div>
  <div class="panel glass"><h4>IHEALYOU bookings by program</h4><canvas id="c3"></canvas></div>
  <div class="panel glass"><h4>News published per month</h4><canvas id="c4"></canvas></div>
</div></div></section>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
var D = <?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
var pal = ['#6c8cff', '#22d3ee', '#a855f7', '#34d399', '#fbbf24', '#f87171'];
Chart.defaults.color = '#9aa6cf';
function mk(id, type, o) { new Chart(document.getElementById(id), { type: type, data: { labels: o.l, datasets: [{ data: o.d, backgroundColor: pal, borderRadius: 8, borderWidth: 0 }] }, options: { plugins: { legend: { display: type === 'doughnut' } }, scales: type === 'bar' ? { y: { beginAtZero: true, ticks: { precision: 0 } } } : {} } }); }
mk('c1', 'doughnut', D.fbCat); mk('c2', 'bar', D.fbRate); mk('c3', 'bar', D.app); mk('c4', 'bar', D.news);
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
