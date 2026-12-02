<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();
$keys = ['site_name' => 'Site name', 'tagline' => 'Tagline', 'about' => 'About text', 'mission' => 'Mission', 'vision' => 'Vision', 'population' => 'Population', 'barangays' => 'Number of barangays', 'land_area' => 'Land area', 'address' => 'Address', 'phone' => 'Phone', 'email' => 'Email', 'facebook' => 'Facebook link'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($keys as $k => $l) q('INSERT INTO lgu_settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, trim($_POST[$k] ?? '')]);
    flash('Settings saved.'); redirect('settings.php');
}
$adminPage = 'settings';
require __DIR__ . '/_top.php';
?>
<h1>Site Settings</h1><br><div class="panel glass" style="max-width:820px"><form method="post"><?= csrf_field() ?>
<?php foreach ($keys as $k => $l): ?><label><?= e($l) ?></label><?= in_array($k, ['about', 'mission', 'vision'], true) ? '<textarea name="' . $k . '" rows="3">' . e(setting($k)) . '</textarea>' : '<input name="' . $k . '" value="' . e(setting($k)) . '">' ?><?php endforeach; ?>
<br><button class="btn">Save settings</button></form></div>
<?php require __DIR__ . '/_bottom.php'; ?>
