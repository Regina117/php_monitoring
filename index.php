<?php
// Подключение к базе данных MariaDB
$servername = "mariadb";
$username = "root";
$password = "root";
$dbname = "monitoring_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Проверка соединения
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Получение количества пользователей из базы данных
$sql = "SELECT COUNT(*) AS user_count FROM users";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$user_count = $row['user_count'];

// Выводим метрики
echo "<h1>System Metrics</h1>";
echo "<p>User count in database: $user_count</p>";
echo "<p>PHP-FPM Status: OK</p>";
echo "<p>MariaDB Status: OK</p>";

// Закрываем соединение
$conn->close();
?>
