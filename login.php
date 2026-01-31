<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8"><title>Login | FashionablyLate</title>
    <style>
        body { font-family: "Georgia", serif; background-color: #fcfaf8; color: #333; padding: 20px; }
        .container { max-width: 400px; margin: 80px auto; background: #fff; padding: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .brand-logo { text-align: center; font-size: 28px; font-weight: bold; letter-spacing: 2px; margin-bottom: 5px; }
        .page-title { text-align: center; font-size: 16px; text-transform: uppercase; letter-spacing: 4px; color: #888; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 13px; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; box-sizing: border-box; }
        button { width: 100%; background: #333; color: white; border: none; padding: 12px; cursor: pointer; text-transform: uppercase; letter-spacing: 2px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="brand-logo">FashionablyLate</div>
        <div class="page-title">Login</div>
        <form action="admin.php" method="post">
            <div class="form-group"><label>メールアドレス</label><input type="email" name="email" placeholder="例: test@example.com" required></div>
            <div class="form-group"><label>パスワード</label><input type="password" name="password" placeholder="例: coachtech1106" required></div>
            <button type="submit">ログイン</button>
        </form>
    </div>
</body>
</html>
