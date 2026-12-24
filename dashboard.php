<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/config.php';
require_login();

$stmt = $pdo->prepare('SELECT name, email, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body><main class="card wide"><div class="top"><div><h1>Dashboard</h1><p class="muted">You are successfully logged in.</p></div><a class="logout" href="logout.php">Logout</a></div>
<h2>Hello, <?= e($user['name']) ?>!</h2><div class="details"><p><strong>Name:</strong> <?= e($user['name']) ?></p><p><strong>Email:</strong> <?= e($user['email']) ?></p><p><strong>Registered:</strong> <?= e($user['created_at']) ?></p></div>
</main></body></html>
