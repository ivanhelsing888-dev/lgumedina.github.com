<?php
$page = 'about'; $title = 'About';
require __DIR__ . '/includes/header.php';
$off = q("SELECT * FROM lgu_officials ORDER BY sort_order, id")->fetchAll();
?>
<div class="wrap page-head"><span class="eyebrow">About</span><h1><span class="grad">Who we are</span></h1><p class="muted"><?= e(setting('about')) ?></p></div>
<section style="padding-top:20px"><div class="wrap grid">
  <div class="panel glass reveal"><h3>Our Mission</h3><p class="muted"><?= e(setting('mission')) ?></p></div>
  <div class="panel glass reveal"><h3>Our Vision</h3><p class="muted"><?= e(setting('vision')) ?></p></div>
</div></section>
<section style="padding-top:0"><div class="wrap stats reveal">
  <div class="stat glass"><b><?= e(setting('population')) ?></b><span>Population</span></div>
  <div class="stat glass"><b><?= e(setting('barangays')) ?></b><span>Barangays</span></div>
  <div class="stat glass"><b style="font-size:1.6rem"><?= e(setting('land_area')) ?></b><span>Land area</span></div>
</div></section>
<section><div class="wrap"><h2 class="title reveal">Local Officials</h2>
  <div class="grid"><?php foreach ($off as $o): $im = img_url($o['photo']); ?>
    <div class="card glass reveal"><div class="cover" <?= $im ? 'style="background-image:url(\'' . e($im) . '\')"' : '' ?>><?= $im ? '' : '&#128100;' ?></div>
    <div class="body"><h3><?= e($o['name']) ?></h3><span class="muted"><?= e($o['position']) ?></span></div></div>
  <?php endforeach; ?></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
