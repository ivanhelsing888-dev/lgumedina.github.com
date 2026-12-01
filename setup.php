<?php
// Run once in the browser: /setup.php?email=admin@lgumedina.com&password=ChooseAStrongOne
// Creates tables and the first LGU admin account. DELETE THIS FILE afterwards.
require __DIR__ . '/config.php';
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
foreach (array_filter(array_map('trim', explode(';', file_get_contents(__DIR__ . '/schema.sql')))) as $sql) $pdo->exec($sql);
$email = $_GET['email'] ?? ''; $pass = $_GET['password'] ?? '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) die('Tables created. Add ?email=...&password=... (min 8 chars) to create the admin.');
$st = $pdo->prepare("INSERT INTO users (name,email,password_hash,role) VALUES ('LGU Admin',?,?, 'admin')");
$st->execute([$email, password_hash($pass, PASSWORD_DEFAULT)]);
echo 'Admin created. Now delete setup.php from the server.';
