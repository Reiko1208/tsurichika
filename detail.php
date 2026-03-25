<?php
session_start();
require_once('db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// 船宿取得
$sql = "SELECT * FROM inns WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$inn = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$inn) {
    echo "船宿が見つかりません";
    exit;
}

// 口コミ取得
$review_sql = "
SELECT reviews.*, users.name 
FROM reviews
JOIN users ON reviews.user_id = users.id
WHERE inn_id = :inn_id
ORDER BY created_at DESC
";

$review_stmt = $pdo->prepare($review_sql);
$review_stmt->bindValue(':inn_id', $id, PDO::PARAM_INT);
$review_stmt->execute();
$reviews = $review_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>船宿詳細</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>船宿詳細</h2>

<p><a href="home.php">一覧へ戻る</a></p>

<div class="card">

<h2><?php echo htmlspecialchars($inn['name'], ENT_QUOTES, 'UTF-8'); ?></h2>

<p class="meta">
<?php echo htmlspecialchars($inn['area'], ENT_QUOTES, 'UTF-8'); ?> /
<?php echo htmlspecialchars($inn['nearest_station'], ENT_QUOTES, 'UTF-8'); ?>駅 徒歩
<?php echo htmlspecialchars($inn['walk_minutes'], ENT_QUOTES, 'UTF-8'); ?>分
</p>

<p>
<?php echo nl2br(htmlspecialchars($inn['description'], ENT_QUOTES, 'UTF-8')); ?>
</p>

<p>
<a href="<?php echo htmlspecialchars($inn['reservation_url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank">
予約サイトを見る
</a>
</p>

</div>

<hr>

<h3>口コミ</h3>

<?php if ($reviews): ?>
    <?php foreach ($reviews as $review): ?>

<div class="review-box">

<p>
<strong><?php echo htmlspecialchars($review['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
</p>

<p>
評価：★<?php echo $review['rating']; ?>
</p>

<p>
<?php echo nl2br(htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8')); ?>
</p>

<p class="meta">
<?php echo $review['created_at']; ?>
</p>

</div>

    <?php endforeach; ?>
<?php else: ?>

<p>まだ口コミはありません。</p>

<?php endif; ?>

<hr>

<div class="card">

<h3>口コミ投稿</h3>

<form action="review_post.php" method="POST">

<input type="hidden" name="inn_id" value="<?php echo $inn['id']; ?>">

<div class="form-row">
    <label>評価</label>
<select name="rating">
<option value="5">5</option>
<option value="4">4</option>
<option value="3">3</option>
<option value="2">2</option>
<option value="1">1</option>
</select>
</div>

<div class="form-row">
    <label>コメント</label>
    <textarea name="comment" rows="4"></textarea>
</div>

<button type="submit">投稿</button>

</form>

</div>

</div>

</body>
</html>