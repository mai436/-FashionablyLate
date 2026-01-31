<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm | FashionablyLate</title>
    <style>
        body { font-family: "Georgia", serif; background-color: #fcfaf8; color: #333; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 2px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .brand-logo { text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 2px; color: #000; margin-bottom: 5px; }
        .page-title { text-align: center; font-size: 18px; text-transform: uppercase; letter-spacing: 4px; color: #888; margin-bottom: 40px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        
        .confirm-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .confirm-table th, .confirm-table td { padding: 15px; border-bottom: 1px solid #f2f2f2; text-align: left; }
        .confirm-table th { width: 30%; font-size: 14px; color: #888; font-weight: bold; }
        .confirm-table td { font-size: 16px; color: #333; }
        
        .btn-group { display: flex; flex-direction: column; gap: 10px; align-items: center; }
        .btn-send { width: 100%; background-color: #333; color: white; border: none; padding: 15px; cursor: pointer; text-transform: uppercase; letter-spacing: 2px; font-size: 16px; }
        .btn-back { color: #333; text-decoration: underline; font-size: 14px; background: none; border: none; cursor: pointer; }
        .btn-send:hover { background-color: #000; }
    </style>
</head>
<body>
    <div class="container">
        <div class="brand-logo">FashionablyLate</div>
        <div class="page-title">Confirm</div>

        <form action="thanks.php" method="post">
            <table class="confirm-table">
                <tr><th>お名前</th><td><?php echo htmlspecialchars($_POST["user_name"] ?? ""); ?></td></tr>
                <tr><th>性別</th><td><?php echo htmlspecialchars($_POST["gender"] ?? ""); ?></td></tr>
                <tr><th>メールアドレス</th><td><?php echo htmlspecialchars($_POST["user_email"] ?? ""); ?></td></tr>
                <tr><th>電話番号</th><td><?php echo htmlspecialchars($_POST["user_tel"] ?? ""); ?></td></tr>
                <tr><th>住所</th><td><?php echo htmlspecialchars($_POST["user_address"] ?? ""); ?></td></tr>
                <tr><th>建物名</th><td><?php echo htmlspecialchars($_POST["user_building"] ?? ""); ?></td></tr>
                <tr><th>お問い合わせの種類</th><td><?php echo htmlspecialchars($_POST["inquiry_type"] ?? ""); ?></td></tr>
                <tr><th>お問い合わせ内容</th><td><?php echo nl2br(htmlspecialchars($_POST["user_message"] ?? "")); ?></td></tr>
            </table>

            <!-- 送信データを隠しパラメータで保持 -->
            <?php foreach ($_POST as $key => $value): ?>
                <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
            <?php endforeach; ?>

            <div class="btn-group">
                <button type="submit" class="btn-send">送信する</button>
                <button type="button" class="btn-back" onclick="history.back()">修正する</button>
            </div>
        </form>
    </div>
</body>
</html>
