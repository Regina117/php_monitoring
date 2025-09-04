<?php
$dbHost = getenv('DB_HOST') ?: 'db';
$dbPort = getenv('DB_PORT') ?: '3306';
$dbName = getenv('DB_NAME') ?: 'appdb';
$dbUser = getenv('DB_USER') ?: 'appuser';
$dbPass = getenv('DB_PASSWORD') ?: 'apppass';

$pdo = null;
$userCount = 'n/a';
$error = null;

try {
    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 2,
    ]);
    $stmt = $pdo->query('SELECT COUNT(*) AS c FROM users');
    $row = $stmt->fetch();
    $userCount = $row ? $row['c'] : 0;
} catch (Throwable $e) {
    $error = $e->getMessage();
}

header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PHP Monitoring App</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 2rem; }
    .card { border: 1px solid #ddd; border-radius: 8px; padding: 1rem 1.25rem; max-width: 720px; }
    .ok { color: #0a7f2e; }
    .err { color: #b00020; }
    code { background: #f5f5f5; padding: 2px 6px; border-radius: 4px; }
  </style>
  </head>
<body>
  <div class="card">
    <h1>PHP Monitoring App</h1>
    <p>Подключение к MariaDB: <?php echo $pdo ? '<span class="ok">OK</span>' : '<span class="err">ERROR</span>'; ?></p>
    <p>Пользователей в БД: <strong><?php echo htmlspecialchars((string)$userCount, ENT_QUOTES, 'UTF-8'); ?></strong></p>
    <?php if ($error): ?>
      <p class="err">Ошибка: <code><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></code></p>
    <?php endif; ?>
    <hr />
    <ul>
      <li>Prometheus: <a href="http://localhost:9090" target="_blank">localhost:9090</a></li>
      <li>Grafana: <a href="http://localhost:3000" target="_blank">localhost:3000</a> (admin / admin)</li>
      <li>Loki: <a href="http://localhost:3100/ready" target="_blank">localhost:3100</a></li>
      <li>Nginx status: <a href="/nginx_status" target="_blank">/nginx_status</a></li>
      <li>PHP-FPM status: <a href="/status" target="_blank">/status</a></li>
    </ul>
  </div>
</body>
</html>


