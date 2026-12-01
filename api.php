<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, X-Auth-Token');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

const CATEGORIES = ['trash', 'road', 'light', 'fire', 'accident', 'other'];
const STATUSES = ['pending', 'acknowledged', 'in_progress', 'resolved', 'rejected'];

function out($data, $code = 200) { http_response_code($code); echo json_encode($data); exit; }
function fail($msg, $code = 400) { out(['error' => $msg], $code); }
function body() {
  static $b = null;
  if ($b === null) { $j = json_decode(file_get_contents('php://input'), true); $b = (is_array($j) ? $j : []) + $_POST; }
  return $b;
}
function me($pdo, $needAdmin = false) {
  $t = $_SERVER['HTTP_X_AUTH_TOKEN'] ?? ($_GET['token'] ?? '');
  if (!$t) fail('Please sign in.', 401);
  $st = $pdo->prepare('SELECT id,name,email,role FROM users WHERE api_token=?'); $st->execute([$t]);
  $u = $st->fetch();
  if (!$u) fail('Session expired. Sign in again.', 401);
  if ($needAdmin && $u['role'] !== 'admin') fail('LGU staff only.', 403);
  return $u;
}
function baseUrl() {
  $s = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  return $s . '://' . $_SERVER['HTTP_HOST'] . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
}
function fmt($r) {
  return [
    'id' => (int)$r['id'], 'category' => $r['category'], 'description' => $r['description'],
    'latitude' => $r['latitude'] !== null ? (float)$r['latitude'] : null,
    'longitude' => $r['longitude'] !== null ? (float)$r['longitude'] : null,
    'address' => $r['address'], 'image_url' => $r['image_path'] ? baseUrl() . '/uploads/' . $r['image_path'] : null,
    'is_emergency' => (bool)$r['is_emergency'], 'status' => $r['status'], 'created_at' => $r['created_at'],
    'reporter' => $r['reporter'] ?? '', 'phone' => $r['phone'] ?? '', 'responses' => $r['responses'] ?? [],
  ];
}
function attachResponses($pdo, $rows) {
  if (!$rows) return [];
  $ids = array_column($rows, 'id');
  $in = implode(',', array_fill(0, count($ids), '?'));
  $st = $pdo->prepare("SELECT x.report_id,x.message,x.status,x.created_at,u.name AS by_name FROM responses x JOIN users u ON u.id=x.admin_id WHERE x.report_id IN ($in) ORDER BY x.id");
  $st->execute($ids);
  $map = [];
  foreach ($st->fetchAll() as $x) $map[$x['report_id']][] = ['message' => $x['message'], 'status' => $x['status'], 'by' => $x['by_name'], 'at' => $x['created_at']];
  foreach ($rows as &$r) $r['responses'] = $map[$r['id']] ?? [];
  return array_map('fmt', $rows);
}
const SELECT_R = 'SELECT r.*,u.name AS reporter,u.phone AS phone FROM reports r JOIN users u ON u.id=r.user_id';

$action = $_GET['action'] ?? '';
try {
switch ($action) {

case 'register': {
  $b = body(); $name = trim($b['name'] ?? ''); $email = strtolower(trim($b['email'] ?? '')); $pw = $b['password'] ?? '';
  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) fail('Enter your name, a valid email and a password of at least 6 characters.');
  $st = $pdo->prepare('SELECT 1 FROM users WHERE email=?'); $st->execute([$email]);
  if ($st->fetch()) fail('That email is already registered.');
  $tok = bin2hex(random_bytes(32));
  $pdo->prepare("INSERT INTO users (name,email,phone,password_hash,role,api_token) VALUES (?,?,?,?, 'resident', ?)")
      ->execute([$name, $email, trim($b['phone'] ?? ''), password_hash($pw, PASSWORD_DEFAULT), $tok]);
  out(['token' => $tok, 'role' => 'resident', 'name' => $name]);
}

case 'login': {
  $b = body(); $st = $pdo->prepare('SELECT * FROM users WHERE email=?'); $st->execute([strtolower(trim($b['email'] ?? ''))]);
  $u = $st->fetch();
  if (!$u || !password_verify($b['password'] ?? '', $u['password_hash'])) fail('Wrong email or password.', 401);
  $tok = bin2hex(random_bytes(32));
  $pdo->prepare('UPDATE users SET api_token=? WHERE id=?')->execute([$tok, $u['id']]);
  out(['token' => $tok, 'role' => $u['role'], 'name' => $u['name']]);
}

case 'create_report': {
  $u = me($pdo); $b = body();
  $cat = $b['category'] ?? '';
  if (!in_array($cat, CATEGORIES, true)) fail('Choose a report type.');
  $desc = trim($b['description'] ?? '');
  if ($desc === '') fail('Describe what is happening.');
  $lat = isset($b['latitude']) && $b['latitude'] !== '' ? (float)$b['latitude'] : null;
  $lng = isset($b['longitude']) && $b['longitude'] !== '' ? (float)$b['longitude'] : null;
  if ($lat !== null && ($lat < -90 || $lat > 90 || $lng === null || $lng < -180 || $lng > 180)) fail('Invalid location.');
  $emergency = in_array($cat, ['fire', 'accident'], true) || !empty($b['is_emergency']) && $b['is_emergency'] !== 'false' && $b['is_emergency'] !== '0' ? 1 : 0;
  $img = null;
  if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['image']['size'] > MAX_UPLOAD_BYTES) fail('Photo is too large (max 8 MB).');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) fail('Photo must be JPG, PNG or WebP.');
    $img = bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $img)) fail('Could not save the photo.', 500);
  }
  $pdo->prepare('INSERT INTO reports (user_id,category,description,latitude,longitude,address,image_path,is_emergency) VALUES (?,?,?,?,?,?,?,?)')
      ->execute([$u['id'], $cat, mb_substr($desc, 0, 1500), $lat, $lng, mb_substr(trim($b['address'] ?? ''), 0, 250), $img, $emergency]);
  out(['id' => (int)$pdo->lastInsertId(), 'is_emergency' => (bool)$emergency]);
}

case 'my_reports': {
  $u = me($pdo);
  $st = $pdo->prepare(SELECT_R . ' WHERE r.user_id=? ORDER BY r.id DESC LIMIT 100'); $st->execute([$u['id']]);
  out(['reports' => attachResponses($pdo, $st->fetchAll())]);
}

case 'list': {
  me($pdo, true);
  $status = $_GET['status'] ?? '';
  if ($status !== '' && in_array($status, STATUSES, true)) { $st = $pdo->prepare(SELECT_R . ' WHERE r.status=? ORDER BY r.id DESC LIMIT 300'); $st->execute([$status]); }
  else { $st = $pdo->query(SELECT_R . ' ORDER BY r.id DESC LIMIT 300'); }
  out(['reports' => attachResponses($pdo, $st->fetchAll())]);
}

case 'detail': {
  $u = me($pdo);
  $st = $pdo->prepare(SELECT_R . ' WHERE r.id=?'); $st->execute([(int)($_GET['id'] ?? 0)]);
  $r = $st->fetch();
  if (!$r || ($u['role'] !== 'admin' && (int)$r['user_id'] !== (int)$u['id'])) fail('Report not found.', 404);
  out(['report' => attachResponses($pdo, [$r])[0]]);
}

case 'respond': {
  $u = me($pdo, true); $b = body();
  $id = (int)($b['report_id'] ?? 0); $status = $b['status'] ?? ''; $msg = trim($b['message'] ?? '');
  if (!in_array($status, STATUSES, true)) fail('Choose a status.');
  if ($msg === '') fail('Write a message for the resident.');
  $st = $pdo->prepare('SELECT 1 FROM reports WHERE id=?'); $st->execute([$id]);
  if (!$st->fetch()) fail('Report not found.', 404);
  $pdo->beginTransaction();
  $pdo->prepare('INSERT INTO responses (report_id,admin_id,message,status) VALUES (?,?,?,?)')->execute([$id, $u['id'], mb_substr($msg, 0, 1500), $status]);
  $pdo->prepare('UPDATE reports SET status=? WHERE id=?')->execute([$status, $id]);
  $pdo->commit();
  out(['ok' => true]);
}

case 'poll': { // lightweight check used by the Android responder service
  me($pdo, true);
  $since = (int)($_GET['since_id'] ?? -1);
  $max = (int)$pdo->query('SELECT COALESCE(MAX(id),0) FROM reports')->fetchColumn();
  if ($since < 0) out(['max_id' => $max, 'reports' => []]);
  $st = $pdo->prepare(SELECT_R . ' WHERE r.id>? ORDER BY r.id LIMIT 50'); $st->execute([$since]);
  out(['max_id' => $max, 'reports' => attachResponses($pdo, $st->fetchAll())]);
}

default: fail('Unknown action.', 404);
}
} catch (PDOException $e) { fail('Database error.', 500); }
