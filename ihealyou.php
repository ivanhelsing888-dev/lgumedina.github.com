<?php
require_once __DIR__ . '/includes/config.php';
$errors = []; $done = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['full_name'] ?? ''); $contact = trim($_POST['contact'] ?? ''); $brgy = trim($_POST['barangay'] ?? '');
    $pid = (int)($_POST['program_id'] ?? 0); $date = $_POST['preferred_date'] ?? ''; $notes = trim($_POST['notes'] ?? '');
    if (!empty($_POST['website'])) exit; // honeypot
    if ($name === '' || $contact === '') $errors[] = 'Name and contact number are required.';
    if (!q("SELECT 1 FROM lgu_ihealyou_programs WHERE id=? AND status='active'", [$pid])->fetch()) $errors[] = 'Please choose a program.';
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d < new DateTime('today')) $errors[] = 'Choose a valid date (today or later).';
    if (!$errors) {
        $ref = 'IHY-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        q('INSERT INTO lgu_ihealyou_appointments (ref_code, program_id, full_name, contact, barangay, preferred_date, notes) VALUES (?,?,?,?,?,?,?)',
          [$ref, $pid, mb_substr($name, 0, 120), mb_substr($contact, 0, 60), mb_substr($brgy, 0, 100), $date, $notes]);
        $done = $ref;
    }
}
$page = 'ihealyou'; $title = 'IHEALYOU';
require __DIR__ . '/includes/header.php';
$progs = q("SELECT * FROM lgu_ihealyou_programs WHERE status='active' ORDER BY id")->fetchAll();
$track = null;
if (!empty($_GET['track'])) $track = q('SELECT a.*, p.name AS program FROM lgu_ihealyou_appointments a JOIN lgu_ihealyou_programs p ON p.id=a.program_id WHERE ref_code=?', [strtoupper(trim($_GET['track']))])->fetch() ?: false;
?>
<div class="wrap page-head"><span class="eyebrow">Flagship Program</span><h1><span class="grad">IHEALYOU</span></h1><p class="muted">Accessible community health services. Pick a program, choose a date, and get a reference code.</p></div>
<section style="padding-top:20px"><div class="wrap">
<div class="grid"><?php foreach ($progs as $p): ?><div class="panel glass reveal"><h3><?= e($p['name']) ?></h3><p class="muted"><?= e($p['description']) ?></p><p class="meta">&#128339; <?= e($p['schedule']) ?><br>&#128205; <?= e($p['venue']) ?></p></div><?php endforeach; ?></div>
</div></section>
<section style="padding-top:0"><div class="wrap grid" style="grid-template-columns:repeat(auto-fit,minmax(320px,1fr))">
<div class="panel glass">
  <h3>Book an appointment</h3>
  <?php if ($done): ?><div class="alert ok">Booked! Your reference code is <b><?= e($done) ?></b>. Keep it to track your appointment.</div><?php endif; ?>
  <?php foreach ($errors as $er): ?><div class="alert err"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post"><?= csrf_field() ?><input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
    <label>Program</label><select name="program_id" required><option value="">Select...</option><?php foreach ($progs as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?></option><?php endforeach; ?></select>
    <div class="row"><div><label>Full name</label><input name="full_name" required maxlength="120"></div><div><label>Contact number</label><input name="contact" required maxlength="60"></div></div>
    <div class="row"><div><label>Barangay</label><input name="barangay" maxlength="100"></div><div><label>Preferred date</label><input type="date" name="preferred_date" min="<?= date('Y-m-d') ?>" required></div></div>
    <label>Notes (optional)</label><textarea name="notes" rows="3"></textarea><br><button class="btn">Submit booking</button>
  </form>
</div>
<div class="panel glass">
  <h3>Track an appointment</h3>
  <form method="get" class="toolbar"><input name="track" placeholder="IHY-XXXXXX" value="<?= e($_GET['track'] ?? '') ?>"><button class="btn">Track</button></form>
  <?php if ($track === false): ?><div class="alert err">No appointment found for that code.</div>
  <?php elseif ($track): ?><p><b><?= e($track['program']) ?></b><br><span class="meta"><?= fmt_date($track['preferred_date'], 'F j, Y') ?></span></p><p>Status: <span class="badge <?= e($track['status']) ?>"><?= e($track['status']) ?></span></p><?php endif; ?>
</div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
