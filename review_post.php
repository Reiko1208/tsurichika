<?php
session_start();
require_once('db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$inn_id = $_POST['inn_id'];
$rating = $_POST['rating'];
$comment = $_POST['comment'];

$sql = "INSERT INTO reviews (user_id, inn_id, rating, comment) 
        VALUES (:user_id, :inn_id, :rating, :comment)";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':inn_id', $inn_id, PDO::PARAM_INT);
$stmt->bindValue(':rating', $rating, PDO::PARAM_INT);
$stmt->bindValue(':comment', $comment, PDO::PARAM_STR);

$stmt->execute();

header("Location: detail.php?id=" . $inn_id);
exit;
?>
