<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();
$cfg = require __DIR__ . '/config_crud.php';
$t = $_GET['t'] ?? '';
if (!isset($cfg[$t])) redirect('index.php');
$c = $cfg[$t];
if (!empty($c['admin_only']) && ($_SESSION['role'] ?? '') !== 'admin') { flash('Admins only.', 'err'); redirect('index.php'); }
$fields = $c['fields'];
$a = $_GET['a'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);
$self = 'crud.php?t=' . urlencode($t);

// ---- DELETE ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'delete') {
    csrf_check();
    $did = (int)($_POST['id'] ?? 0);
    if ($t === 'users' && $did === (int)$_SESSION['uid']) { flash('You cannot delete your own account.', 'err'); redirect($self); }
    q("DELETE FROM `lgu_$t` WHERE id=?", [$did]);
    flash('Deleted.'); redirect($self);
}

// ---- SAVE ----
$errors = []; $row = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'save') {
    csrf_check();
    $cols = []; $vals = [];
    $existing = $id ? q("SELECT * FROM `lgu_$t` WHERE id=?", [$id])->fetch() : null;
    foreach ($fields as $name => $f) {
        [$type, $label] = $f; $req = $f[2] ?? false; $opts = $f[3] ?? [];
        $v = $_POST[$name] ?? '';
        if (is_string($v)) $v = trim($v);
        if ($type === 'image') {
            $up = upload_image($name);
            if ($up) { $cols[] = $name; $vals[] = $up; }
            elseif (!$existing) { $cols[] = $name; $vals[] = null; }
            continue;
        }
        if ($type === 'password') {
            if ($v !== '') { if (strlen($v) < 8) $errors[] = 'Password must be at least 8 characters.'; else { $cols[] = $name; $vals[] = password_hash($v, PASSWORD_DEFAULT); } }
            elseif (!$existing) $errors[] = 'Password is required.';
            continue;
        }
        if ($req && $v === '') { $errors[] = "$label is required."; }
        if ($type === 'datetime' && $v !== '') $v = str_replace('T', ' ', $v) . (strlen($v) === 16 ? ':00' : '');
        if ($type === 'number') $v = (int)$v;
        if ($type === 'select' && !isset($opts[$v])) $v = array_key_first($opts);
        if (in_array($type, ['date', 'datetime'], true) && $v === '') $v = null;
        $cols[] = $name; $vals[] = $v;
        $row[$name] = $v;
    }
    if (!$errors) {
        try {
            if ($id) {
                q("UPDATE `lgu_$t` SET " . implode(',', array_map(fn($x) => "`$x`=?", $cols)) . ' WHERE id=?', array_merge($vals, [$id]));
            } else {
                q("INSERT INTO `lgu_$t` (" . implode(',', array_map(fn($x) => "`$x`", $cols)) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', $vals);
            }
            flash('Saved.'); redirect($self);
        } catch (PDOException $ex) {
            $errors[] = $ex->getCode() == 23000 ? 'That value already exists (duplicate).' : 'Database error.';
        }
    }
    $a = $id ? 'edit' : 'new';
}

$adminPage = $t;
require __DIR__ . '/_top.php';

// ---- FORM ----
if ($a === 'new' || $a === 'edit') {
    if ($a === 'edit') { $row = q("SELECT * FROM `lgu_$t` WHERE id=?", [$id])->fetch() ?: []; if (!$row) redirect($self); }
    elseif ($a === 'new' && !empty($c['no_create'])) redirect($self);
    ?>
    <h1><?= $a === 'new' ? 'New' : 'Edit' ?> &middot; <?= e($c['label']) ?></h1><br>
    <?php foreach ($errors as $er): ?><div class="alert err"><?= e($er) ?></div><?php endforeach; ?>
    <div class="panel glass" style="max-width:820px">
    <?php foreach ($c['readonly'] ?? [] as $ro): ?><p><b><?= e(ucfirst($ro)) ?>:</b> <?= nl2br(e($row[$ro] ?? '')) ?></p><?php endforeach; ?>
    <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="do" value="save">
    <?php foreach ($fields as $name => $f):
        [$type, $label] = $f; $opts = $f[3] ?? []; $val = $row[$name] ?? ''; ?>
      <label><?= e($label) ?><?= !empty($f[2]) ? ' *' : '' ?></label>
      <?php if ($type === 'textarea'): ?><textarea name="<?= $name ?>" rows="7"><?= e($val) ?></textarea>
      <?php elseif ($type === 'select'): ?><select name="<?= $name ?>"><?php foreach ($opts as $k => $l): ?><option value="<?= e($k) ?>" <?= (string)$val === (string)$k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
      <?php elseif ($type === 'image'): ?><?php if ($val): ?><img src="<?= e(img_url($val)) ?>" alt="" style="height:90px;border-radius:10px;margin-bottom:8px"><?php endif; ?><input type="file" name="<?= $name ?>" accept="image/jpeg,image/png,image/webp,image/gif">
      <?php elseif ($type === 'datetime'): ?><input type="datetime-local" name="<?= $name ?>" value="<?= $val ? e(date('Y-m-d\TH:i', strtotime($val))) : '' ?>">
      <?php elseif ($type === 'date'): ?><input type="date" name="<?= $name ?>" value="<?= $val ? e(substr($val, 0, 10)) : ($a === 'new' && $name === 'published_at' ? date('Y-m-d') : '') ?>">
      <?php elseif ($type === 'number'): ?><input type="number" name="<?= $name ?>" value="<?= e($val === '' ? 0 : $val) ?>">
      <?php elseif ($type === 'password'): ?><input type="password" name="<?= $name ?>" autocomplete="new-password">
      <?php else: ?><input name="<?= $name ?>" value="<?= e($val) ?>"><?php endif; ?>
    <?php endforeach; ?>
    <br><button class="btn">Save</button> <a class="btn ghost" href="<?= $self ?>">Cancel</a></form></div>
    <?php require __DIR__ . '/_bottom.php'; exit;
}

// ---- LIST ----
$s = trim($_GET['s'] ?? ''); $pg = max(1, (int)($_GET['p'] ?? 1)); $per = 15;
$where = '1'; $p = [];
if ($s !== '' && !empty($c['search'])) { $where = '(' . implode(' OR ', array_map(fn($x) => "`$x` LIKE ?", $c['search'])) . ')'; $p = array_fill(0, count($c['search']), "%$s%"); }
$total = (int)q("SELECT COUNT(*) FROM `lgu_$t` WHERE $where", $p)->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$rows = q("SELECT * FROM `lgu_$t` WHERE $where ORDER BY {$c['order']} LIMIT $per OFFSET " . (($pg - 1) * $per), $p)->fetchAll();
?>
<div class="head"><h1><?= e($c['label']) ?> <span class="meta">(<?= $total ?>)</span></h1>
<?php if (empty($c['no_create'])): ?><a class="btn sm" href="<?= $self ?>&a=new">+ New</a><?php endif; ?></div>
<form class="toolbar" method="get"><input type="hidden" name="t" value="<?= e($t) ?>"><input name="s" placeholder="Search..." value="<?= e($s) ?>"><button class="btn sm">Search</button></form>
<div class="panel glass" style="padding:8px"><table><thead><tr><?php foreach ($c['list'] as $col): ?><th><?= e(ucwords(str_replace('_', ' ', $col))) ?></th><?php endforeach; ?><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<?php foreach ($c['list'] as $col): $v = $r[$col] ?? ''; ?><td><?php if (in_array($col, ['status', 'level', 'role'], true)): ?><span class="badge <?= e($v) ?>"><?= e($v) ?></span><?php else: echo e(mb_strimwidth((string)$v, 0, 70, '...')); endif; ?></td><?php endforeach; ?>
<td class="actions"><a class="btn ghost sm" href="<?= $self ?>&a=edit&id=<?= (int)$r['id'] ?>">Edit</a>
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn danger sm" data-confirm="Delete this record permanently?">Delete</button></form></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="9" class="muted">Nothing here yet.</td></tr>'; ?></tbody></table></div>
<?php if ($pages > 1): ?><div class="pager"><?php for ($i = 1; $i <= $pages; $i++): echo $i === $pg ? "<span class='cur'>$i</span>" : '<a href="' . $self . '&s=' . urlencode($s) . '&p=' . $i . '">' . $i . '</a>'; endfor; ?></div><?php endif; ?>
<?php require __DIR__ . '/_bottom.php'; ?>
