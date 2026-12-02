<?php
require_once __DIR__ . '/includes/config.php';
$errors = []; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (!empty($_POST['website'])) exit;
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $msg = trim($_POST['message'] ?? '');
    $cat = in_array($_POST['category'] ?? '', ['Suggestion', 'Complaint', 'Compliment', 'Inquiry'], true) ? $_POST['category'] : 'Suggestion';
    $rating = min(5, max(1, (int)($_POST['rating'] ?? 5)));
    if (mb_strlen($msg) < 10) $errors[] = 'Please write at least 10 characters.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email looks invalid.';
    if (!isset($_SESSION['fb_last'])) $_SESSION['fb_last'] = 0;
    if (time() - $_SESSION['fb_last'] < 30) $errors[] = 'Please wait a bit before sending another message.';
    if (!$errors) {
        q('INSERT INTO lgu_feedback (name,email,category,rating,message) VALUES (?,?,?,?,?)', [mb_substr($name, 0, 120) ?: null, $email ?: null, $cat, $rating, mb_substr($msg, 0, 3000)]);
        $_SESSION['fb_last'] = time(); $ok = true;
    }
}
$page = 'feedback'; $title = 'Feedback';
require __DIR__ . '/includes/header.php';
?>
<div class="wrap page-head"><span class="eyebrow">Your voice matters</span><h1><span class="grad">Feedback</span></h1></div>
<section style="padding-top:20px"><div class="wrap" style="max-width:720px"><div class="panel glass">
<?php if ($ok): ?><div class="alert ok">Thank you! Your feedback has been received.</div><?php endif; ?>
<?php foreach ($errors as $er): ?><div class="alert err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post"><?= csrf_field() ?><input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
<div class="row"><div><label>Name (optional)</label><input name="name" maxlength="120"></div><div><label>Email (optional)</label><input type="email" name="email" maxlength="160"></div></div>
<label>Type</label><select name="category"><option>Suggestion</option><option>Complaint</option><option>Compliment</option><option>Inquiry</option></select>
<label>Rate your experience</label><div class="stars"><?php for ($i = 5; $i >= 1; $i--): ?><input type="radio" name="rating" id="s<?= $i ?>" value="<?= $i ?>" <?= $i === 5 ? 'checked' : '' ?>><label for="s<?= $i ?>">&#9733;</label><?php endfor; ?></div>
<label>Message</label><textarea name="message" rows="5" required></textarea><br><button class="btn">Send feedback</button>
</form></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
