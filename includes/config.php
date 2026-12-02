<?php
// ---- EDIT THESE ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'lgumedina');
define('DB_USER', 'root');
define('DB_PASS', '');
// --------------------
session_start();
date_default_timezone_set('Asia/Manila');

$__script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$__base = preg_replace('#/admin$#', '', rtrim($__script, '/'));
define('BASE_URL', $__base);
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');

function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function setting(string $k, string $d = ''): string {
    static $c = null;
    if ($c === null) { $c = []; foreach (q('SELECT k,v FROM lgu_settings')->fetchAll() as $r) $c[$r['k']] = $r['v']; }
    return $c[$k] ?? $d;
}
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Invalid request token. Go back and try again.'); } }
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function redirect(string $url): void { header('Location: ' . $url); exit; }
function is_admin(): bool { return !empty($_SESSION['uid']); }
function require_admin(): void { if (!is_admin()) redirect(BASE_URL . '/admin/login.php'); }
function img_url(?string $f): ?string { return $f ? BASE_URL . '/uploads/' . rawurlencode($f) : null; }
function upload_image(string $field): ?string {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
    if ($_FILES[$field]['size'] > 4 * 1024 * 1024) return null;
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$field]['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
    if (!$ext) return null;
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    return move_uploaded_file($_FILES[$field]['tmp_name'], UPLOAD_DIR . $name) ? $name : null;
}
function paragraphs(string $t): string {
    $out = '';
    foreach (preg_split('/\n\s*\n/', trim($t)) as $p) $out .= '<p>' . nl2br(e(trim($p))) . '</p>';
    return $out;
}
function fmt_date($d, string $f = 'M j, Y'): string { return $d ? date($f, strtotime($d)) : ''; }
function lines(string $t): array { return array_values(array_filter(array_map('trim', preg_split('/\R/', $t)))); }
