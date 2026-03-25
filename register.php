<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>新規登録</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-box">

<h2>新規会員登録</h2>
<p class="top-message">口コミ投稿には会員登録が必要です</p>

<form action="register_act.php" method="POST">

    <p>ユーザー名</p>
    <input type="text" name="name" required>

    <p>メールアドレス</p>
    <input type="email" name="email" required>

    <p>パスワード</p>
    <input type="password" name="password" required>

    <div class="form-actions">
        <button type="submit">登録する</button>
    </div>

</form>

<p>
    <a href="index.php">ログイン画面へ戻る</a>
</p>

</div>

</body>
</html>