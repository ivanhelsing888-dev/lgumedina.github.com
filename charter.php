<?php
$page = 'charter'; $title = 'Citizens Charter';
require __DIR__ . '/includes/header.php';
$s = trim($_GET['s'] ?? ''); $office = trim($_GET['office'] ?? '');
$where = ["status='published'"]; $p = [];
if ($s !== '') { $where[] = '(service LIKE ? OR description LIKE ?)'; $p[] = "%$s%"; $p[] = "%$s%"; }
if ($office !== '') { $where[] = 'office = ?'; $p[] = $office; }
$rows = q('SELECT * FROM lgu_charter_services WHERE ' . implode(' AND ', $where) . ' ORDER BY office, service', $p)->fetchAll();
$offices = q("SELECT DISTINCT office FROM lgu_charter_services WHERE status='published' ORDER BY office")->fetchAll(PDO::FETCH_COLUMN);
?>
<div class="wrap page-head"><span class="eyebrow">Transparency</span><h1><span class="grad">Citizens Charter</span></h1><p class="muted">Find requirements, steps, fees and processing time for every public service.</p></div>
<section style="padding-top:20px"><div class="wrap">
<form class="toolbar" method="get"><input name="s" placeholder="Search a service..." value="<?= e($s) ?>">
<select name="office"><option value="">All offices</option><?php foreach ($offices as $o): ?><option <?= $o === $office ? 'selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select>
<button class="btn">Search</button></form>
<?php foreach ($rows as $r): ?>
<details class="acc glass reveal"><summary><span><?= e($r['service']) ?> <span class="tag"><?= e($r['office']) ?></span></span></summary>
<div class="in">
  <div><h4>Description</h4><p class="muted"><?= e($r['description']) ?></p><p class="meta">Fees: <b><?= e($r['fees']) ?></b><br>Processing time: <b><?= e($r['processing_time']) ?></b><br>Person responsible: <b><?= e($r['person_responsible']) ?></b></p></div>
  <div><h4>Requirements</h4><ul><?php foreach (lines((string)$r['requirements']) as $l) echo '<li>' . e($l) . '</li>'; ?></ul></div>
  <div><h4>Steps</h4><ol><?php foreach (lines((string)$r['steps']) as $l) echo '<li>' . e($l) . '</li>'; ?></ol></div>
</div></details>
<?php endforeach; if (!$rows) echo '<p class="muted">No services found.</p>'; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
