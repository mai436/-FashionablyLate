<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<div style=\"background:#d4edda; color:#155724; padding:15px; border-radius:5px; border:1px solid #c3e6cb; margin:20px auto; max-width:600px; text-align:center;\">";
    echo "<strong>【送信を受け付けました】</strong><br>";
    echo htmlspecialchars($_POST["user_name"]) . " 様、ありがとうございます。";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FashionablyLate | Contact</title>
    <style>
        body { font-family: "Georgia", serif; background-color: #fcfaf8; color: #333; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 2px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        
        /* ロゴ部分 */
        .brand-logo { text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 2px; color: #000; margin-bottom: 5px; }
        .page-title { text-align: center; font-size: 18px; text-transform: uppercase; letter-spacing: 4px; color: #888; margin-bottom: 40px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        
        .form-group { margin-bottom: 25px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; font-size: 14px; }
        input[type="text"], input[type="email"], input[type="tel"], select, textarea {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-size: 16px; transition: border 0.3s;
        }
        input:focus, textarea:focus { border-color: #000; outline: none; }
        
        .radio-group { display: flex; gap: 20px; align-items: center; padding: 5px 0; }
        .radio-group label { display: inline; font-weight: normal; margin: 0; cursor: pointer; }
        
        button {
            width: 100%; background-color: #333; color: white; border: none; padding: 15px; border-radius: 0;
            font-size: 16px; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: background 0.3s;
        }
        button:hover { background-color: #000; }
    </style>
</head>
<body>
    <div class="container">
        <!-- 指定されたタイトル構成 -->
        <div class="brand-logo">FashionablyLate</div>
        <div class="page-title">Contact</div>

        <form action="confirm.php" method="post">
            <div class="form-group">
                <label>お名前</label>
                <input type="text" name="user_name" placeholder="Name" required>
            </div>
            
            <div class="form-group">
                <label>性別</label>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="男"> 男</label>
                    <label><input type="radio" name="gender" value="女"> 女</label>
                </div>
            </div>

            <div class="form-group">
                <label>メールアドレス</label>
                <input type="email" name="user_email" placeholder="Email Address" required>
            </div>

            <div class="form-group">
                <label>電話番号</label>
                <input type="tel" name="user_tel" placeholder="Phone Number">
            </div>

            <div class="form-group">
                <label>住所</label>
                <input type="text" name="user_address" placeholder="Address">
            </div>

            <div class="form-group">
                <label>建物名</label>
                <input type="text" name="user_building" placeholder="Building Name">
            </div>

            <div class="form-group">
                <label>お問い合わせの種類</label>
                <select name="inquiry_type">
                    <option value="サービスについて">サービスについて</option>
                    <option value="採用について">採用について</option>
                    <option value="その他">その他</option>
                </select>
            </div>

            <div class="form-group">
                <label>お問い合わせ内容</label>
                <textarea name="user_message" rows="5" placeholder="Message" required></textarea>
            </div>

            <button type="submit">送信する</button>
        </form>
    </div>
</body>
</html>
