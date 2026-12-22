
<?php

// 1. DB接続
require_once __DIR__ . '/funcs.php';
$pdo = db_conn();

// 2. SQL作成
$stmt = $pdo->prepare(
    'SELECT * FROM gs_partner_channel_table ORDER BY id DESC'
);


// 3. SQL実行
try {
    $stmt->execute();
} catch (PDOException $e) {
    exit('SQLError:' . $e->getMessage());
}


// 4. 実行後の処理
$view = '';

while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $view .= '<tr>';

    $view .= '<td>' . htmlspecialchars($result['id'], ENT_QUOTES, 'UTF-8') . '</td>';
    $view .= '<td>' . htmlspecialchars($result['date'], ENT_QUOTES, 'UTF-8') . '</td>';
    $view .= '<td>' . htmlspecialchars($result['target'], ENT_QUOTES, 'UTF-8') . '</td>';
    $view .= '<td>' . htmlspecialchars($result['contract_value'], ENT_QUOTES, 'UTF-8') . '</td>';
    $view .= '<td>' . htmlspecialchars($result['buying_process'], ENT_QUOTES, 'UTF-8') . '</td>';
    $view .= '<td>' . htmlspecialchars($result['sales_process'], ENT_QUOTES, 'UTF-8') . '</td>';
    $view .= '<td>' . htmlspecialchars($result['business_stage'], ENT_QUOTES, 'UTF-8') . '</td>';
    $view .= '<td>' . htmlspecialchars($result['result_type'], ENT_QUOTES, 'UTF-8') . '</td>';

    $view .= '</tr>';
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>診断履歴 | Partner Channel Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Partner Channel Finder</h1>
    <h2>診断履歴一覧</h2>

    <div class="table-wrapper">
    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>診断日時</th>
                <th>販売対象</th>
                <th>年間売上</th>
                <th>購買行動</th>
                <th>営業プロセス</th>
                <th>事業段階</th>
                <th>診断結果</th>
            </tr>
        </thead>

        <tbody>
            <?= $view ?>
        </tbody>

    </table>
    </div>

    <p><a href="index.php">診断画面に戻る</a></p>

</body>
</html>
