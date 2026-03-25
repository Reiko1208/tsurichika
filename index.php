<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>ログイン</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-box">

<h2>つりちか ログイン</h2>
<p class="top-message">電車で行ける船宿を探そう</p>

<form action="login.php" method="POST">

    <p>メールアドレス</p>
    <input type="email" name="email" required>

    <p>パスワード</p>
    <input type="password" name="password" required>

    <div class="form-actions">
        <button type="submit">ログイン</button>
    </div>

</form>

<p>
    <a href="register.php">新規登録はこちら</a>
</p>

</div>

</body>
</html>