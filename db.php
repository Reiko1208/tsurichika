<?php
$host = 'mysql80.knc1212.sakura.ne.jp';
$dbname = 'knc1212_funayado_db';
$user = 'knc1212_funayado_db';
$pass = 'funayado1234';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'DB接続エラー: ' . $e->getMessage();
    exit;
}
?>