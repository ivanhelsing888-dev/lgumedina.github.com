<?php
$page = 'index'; $title = 'Home';
require __DIR__ . '/includes/header.php';
$news = q("SELECT * FROM lgu_news WHERE status='published' ORDER BY published_at DESC, id DESC LIMIT 3")->fetchAll();
$events = q("SELECT * FROM lgu_events WHERE status='published' AND event_date >= NOW() ORDER BY event_date LIMIT 3")->fetchAll();
$spots = q("SELECT * FROM lgu_tourism WHERE status='published' ORDER BY id DESC LIMIT 3")->fetchAll();
$counts = [
  'Services' => q("SELECT COUNT(*) FROM lgu_charter_services WHERE status='published'")->fetchColumn(),
  'News posts' => q("SELECT COUNT(*) FROM lgu_news WHERE status='published'")->fetchColumn(),
  'Upcoming events' => q("SELECT COUNT(*) FROM lgu_events WHERE status='published' AND event_date >= NOW()")->fetchColumn(),
  'Health bookings' => q("SELECT COUNT(*) FROM lgu_ihealyou_appointments")->fetchColumn(),
];
?>
<section class="hero"><div class="wrap">
  <span class="eyebrow">Official Digital Hub</span>
  <h1><span class="grad"><?= e(setting('site_name')) ?></span></h1>
  <p><?= e(setting('tagline')) ?></p>
  <a class="btn" href="charter.php">Explore Services</a> <a class="btn ghost" href="ihealyou.php">Book a Health Visit</a>
</div></section>

<section style="padding-top:0"><div class="wrap stats reveal">
<?php foreach ($counts as $l => $n): ?><div class="stat glass"><b data-count="<?= (int)$n ?>">0</b><span><?= e($l) ?></span></div><?php endforeach; ?>
</div></section>

<section><div class="wrap">
  <div class="head reveal"><div><span class="eyebrow">Latest</span><h2 class="title">News &amp; Announcements</h2></div><a class="btn ghost sm" href="news.php">All news</a></div>
  <div class="grid">
  <?php foreach ($news as $n): $im = img_url($n['image']); ?>
    <article class="card glass reveal">
      <div class="cover" <?= $im ? 'style="background-image:url(\'' . e($im) . '\')"' : '' ?>><?= $im ? '' : '&#128240;' ?></div>
      <div class="body"><span class="tag"><?= e($n['category']) ?></span>
      <h3><a href="news_detail.php?id=<?= (int)$n['id'] ?>"><?= e($n['title']) ?></a></h3>
      <p class="muted"><?= e($n['summary']) ?></p><span class="meta"><?= fmt_date($n['published_at']) ?></span></div>
    </article>
  <?php endforeach; if (!$news) echo '<p class="muted">No news yet.</p>'; ?>
  </div>
</div></section>

<section><div class="wrap"><div class="promo glass reveal">
  <span class="eyebrow">Flagship Program</span>
  <h2 class="title">IHEALYOU &mdash; Health services close to home</h2>
  <p class="muted">Book check-ups, maternal and child care, dental services and more. Get a reference code instantly and track your visit.</p>
  <div><a class="btn" href="ihealyou.php">Book an appointment</a></div>
</div></div></section>

<section><div class="wrap">
  <div class="head reveal"><div><span class="eyebrow">Mark your calendar</span><h2 class="title">Upcoming Events</h2></div><a class="btn ghost sm" href="events.php">All events</a></div>
  <?php foreach ($events as $ev): ?>
    <div class="ev glass reveal"><div class="date-badge"><b><?= date('d', strtotime($ev['event_date'])) ?></b><span><?= date('M', strtotime($ev['event_date'])) ?></span></div>
    <div><h3><?= e($ev['title']) ?></h3><span class="meta"><?= date('g:i A', strtotime($ev['event_date'])) ?> &middot; <?= e($ev['venue']) ?></span></div></div>
  <?php endforeach; if (!$events) echo '<p class="muted">No upcoming events.</p>'; ?>
</div></section>

<section><div class="wrap">
  <div class="head reveal"><div><span class="eyebrow">Discover</span><h2 class="title">Tourism Highlights</h2></div><a class="btn ghost sm" href="tourism.php">All spots</a></div>
  <div class="grid">
  <?php foreach ($spots as $s): $im = img_url($s['image']); ?>
    <div class="card glass reveal"><div class="cover" <?= $im ? 'style="background-image:url(\'' . e($im) . '\')"' : '' ?>><?= $im ? '' : '&#127796;' ?></div>
    <div class="body"><span class="tag"><?= e($s['category']) ?></span><h3><?= e($s['name']) ?></h3><p class="muted"><?= e(mb_strimwidth((string)$s['description'], 0, 110, '...')) ?></p></div></div>
  <?php endforeach; ?>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
