<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8"><title>Register | FashionablyLate</title>
    <style>
        body { font-family: "Georgia", serif; background-color: #fcfaf8; color: #333; padding: 20px; }
        .container { max-width: 400px; margin: 60px auto; background: #fff; padding: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .brand-logo { text-align: center; font-size: 28px; font-weight: bold; letter-spacing: 2px; margin-bottom: 5px; }
        .page-title { text-align: center; font-size: 16px; text-transform: uppercase; letter-spacing: 4px; color: #888; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 13px; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; box-sizing: border-box; }
        button { width: 100%; background: #333; color: white; border: none; padding: 12px; cursor: pointer; text-transform: uppercase; letter-spacing: 2px; margin-top: 10px; }
        .link { text-align: center; margin-top: 15px; font-size: 12px; }
        .link a { color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <div class="brand-logo">FashionablyLate</div>
        <div class="page-title">Register</div>
        <form action="login.php" method="post">
            <div class="form-group"><label>お名前</label><input type="text" name="name" placeholder="例: 山田 太郎" required></div>
            <div class="form-group"><label>メールアドレス</label><input type="email" name="email" placeholder="例: test@example.com" required></div>
            <div class="form-group"><label>パスワード</label><input type="password" name="password" placeholder="例: coachtech1106" required></div>
            <button type="submit">登録</button>
        </form>
        <div class="link"><a href="login.php">login</a></div>
    </div>
</body>
</html>
