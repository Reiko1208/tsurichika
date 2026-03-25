<?php
session_start();
require_once('db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "
SELECT reviews.*, inns.name AS inn_name
FROM reviews
JOIN inns ON reviews.inn_id = inns.id
WHERE reviews.user_id = :user_id
ORDER BY reviews.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>マイページ</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>マイページ</h2>

<p class="top-message">
こんにちは、<?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?> さん
</p>

<div class="nav">
    <a href="home.php">船宿一覧へ戻る</a>
    <a href="logout.php">ログアウト</a>
</div>

<hr>

<h3>自分の口コミ</h3>

<?php if ($reviews): ?>
    <?php foreach ($reviews as $review): ?>
        <div class="review-box">
            <p><strong>船宿：</strong><?php echo htmlspecialchars($review['inn_name'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>評価：</strong>★<?php echo $review['rating']; ?></p>
            <p><?php echo nl2br(htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8')); ?></p>
            <p class="meta"><?php echo $review['created_at']; ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="card">
        <p>まだ口コミはありません。</p>
    </div>
<?php endif; ?>

</div>

</body>
</html>