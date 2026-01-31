<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | FashionablyLate</title>
    <style>
        body { font-family: "Georgia", serif; background-color: #fcfaf8; color: #333; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .brand-logo { text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 2px; color: #000; margin-bottom: 5px; }
        .page-title { text-align: center; font-size: 18px; text-transform: uppercase; letter-spacing: 4px; color: #888; margin-bottom: 30px; }
        
        /* 検索フォームエリア */
        .search-area { background: #f9f9f9; padding: 25px; margin-bottom: 30px; border: 1px solid #eee; }
        .search-row { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 15px; }
        .search-row input, .search-row select { padding: 10px; border: 1px solid #ddd; font-size: 14px; flex: 1; min-width: 150px; }
        
        .btn-group { display: flex; justify-content: center; gap: 20px; }
        .btn-search { background: #333; color: white; border: none; padding: 10px 40px; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; }
        .btn-reset { background: none; color: #888; border: none; text-decoration: underline; cursor: pointer; font-size: 14px; }
        
        /* テーブルエリア */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #333; color: white; padding: 15px; text-align: left; font-size: 13px; font-weight: normal; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        
        /* ページネーション (12345) */
        .pagination { display: flex; justify-content: center; gap: 10px; margin-top: 30px; }
        .pagination span, .pagination a { padding: 8px 12px; border: 1px solid #ddd; text-decoration: none; color: #333; font-size: 14px; }
        .pagination .active { background: #333; color: white; border-color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <div class="brand-logo">FashionablyLate</div>
        <div class="page-title">Admin</div>

        <!-- 検索フォーム -->
        <form class="search-area" action="admin.php" method="get">
            <div class="search-row">
                <input type="text" name="keyword" placeholder="名前・メールアドレス">
                <select name="gender">
                    <option value="">性別：全て</option>
                    <option value="男">男</option>
                    <option value="女">女</option>
                </select>
                <select name="type">
                    <option value="">お問い合わせの種類</option>
                    <option value="サービス">サービスについて</option>
                    <option value="採用">採用について</option>
                    <option value="その他">その他</option>
                </select>
                <input type="date" name="date"> <!-- ここが日付選択 -->
            </div>
            <div class="btn-group">
                <button type="submit" class="btn-search">検索</button>
                <button type="reset" class="btn-reset">リセット</button>
            </div>
        </form>

        <!-- 一覧表 -->
        <table>
            <thead>
                <tr>
                    <th>お名前</th>
                    <th>メールアドレス</th>
                    <th>性別</th>
                    <th>お問い合わせの種類</th>
                    <th>年月日</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>テスト 太郎</td>
                    <td>test@example.com</td>
                    <td>男</td>
                    <td>サービスについて</td>
                    <td>2026/01/31</td>
                </tr>
            </tbody>
        </table>

        <!-- ページネーション -->
        <div class="pagination">
            <span class="active">1</span>
            <a href="#">2</a>
            <a href="#">3</a>
            <a href="#">4</a>
            <a href="#">5</a>
        </div>
    </div>
</body>
</html>
