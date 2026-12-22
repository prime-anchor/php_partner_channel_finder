
<?php

// POSTデータ取得
$target = $_POST['target'];
$contract_value = $_POST['contract_value'];
$buying_process = $_POST['buying_process'];
$sales_process = $_POST['sales_process'];
$business_stage = $_POST['business_stage'];


// 診断ロジック（AI生成）

// 各戦略の初期スコア
$points = [
    '戦略的販売代理店型' => 0,
    '分散型販売代理店モデル' => 0,
    '専門家・紹介パートナー型' => 0,
    '顧客リファラル型' => 0,
    '共同提案・アライアンス型' => 0
];

// Q1. 主な販売対象
if ($target == "大企業") {
    $points['戦略的販売代理店型'] += 3;
    $points['共同提案・アライアンス型'] += 2;
} elseif ($target == "中堅企業") {
    $points['戦略的販売代理店型'] += 2;
    $points['専門家・紹介パートナー型'] += 2;
} elseif ($target == "中小企業") {
    $points['分散型販売代理店モデル'] += 3;
    $points['専門家・紹介パートナー型'] += 2;
    $points['顧客リファラル型'] += 2;
} else {
    $points['分散型販売代理店モデル'] += 3;
    $points['顧客リファラル型'] += 2;
}

// Q2. 顧客1社あたりの年間売上
if ($contract_value == "10万円未満") {
    $points['顧客リファラル型'] += 3;
    $points['専門家・紹介パートナー型'] += 1;
} elseif ($contract_value == "10〜50万円") {
    $points['分散型販売代理店モデル'] += 3;
    $points['専門家・紹介パートナー型'] += 2;
} elseif ($contract_value == "50〜300万円") {
    $points['戦略的販売代理店型'] += 2;
    $points['専門家・紹介パートナー型'] += 2;
    $points['共同提案・アライアンス型'] += 2;
} else {
    $points['戦略的販売代理店型'] += 3;
    $points['共同提案・アライアンス型'] += 3;
}

// Q3. 顧客の購買行動
if ($buying_process == "機能・価格比較") {
    $points['分散型販売代理店モデル'] += 3;
    $points['顧客リファラル型'] += 2;
} elseif ($buying_process == "第三者の推奨") {
    $points['専門家・紹介パートナー型'] += 4;
    $points['顧客リファラル型'] += 3;
} elseif ($buying_process == "個別提案") {
    $points['戦略的販売代理店型'] += 3;
    $points['専門家・紹介パートナー型'] += 2;
} else {
    $points['共同提案・アライアンス型'] += 5;
}

// Q4. 営業プロセス
if ($sales_process == "商品説明") {
    $points['分散型販売代理店モデル'] += 3;
    $points['顧客リファラル型'] += 3;
} elseif ($sales_process == "定型提案") {
    $points['分散型販売代理店モデル'] += 3;
    $points['戦略的販売代理店型'] += 2;
} elseif ($sales_process == "個別提案") {
    $points['専門家・紹介パートナー型'] += 3;
    $points['戦略的販売代理店型'] += 2;
    $points['共同提案・アライアンス型'] += 2;
} else {
    $points['共同提案・アライアンス型'] += 3;
    $points['専門家・紹介パートナー型'] += 3;
}

// スコアを高い順に並べ替える
arsort($points);

// Q5. 事業段階を踏まえた最終判定
if ($business_stage == "市場検証" ||
    $business_stage == "販売方法未確立") {

    $result_type = "直販優先型";

} else {
    // 最高点の戦略を取得
    $top_score = max($points);
    $top_types = array_keys($points, $top_score);

    if (count($top_types) > 1) {
        $result_type = "複数戦略を並行検討";
    } else {
        $result_type = $top_types[0];
    }
}

// スコアをDB保存用の文字列に変換
$scores = json_encode($points, JSON_UNESCAPED_UNICODE);



// 1. DB接続
require_once __DIR__ . '/funcs.php';
$pdo = db_conn();

// 2. SQL作成
$stmt = $pdo->prepare(
    'INSERT INTO gs_partner_channel_table
    (id, target, contract_value, buying_process, sales_process,
    business_stage, result_type, scores, date)
    VALUES
    (NULL, :target, :contract_value, :buying_process, :sales_process,
    :business_stage, :result_type, :scores, NOW())'
);

$stmt->bindValue(':target', $target, PDO::PARAM_STR);
$stmt->bindValue(':contract_value', $contract_value, PDO::PARAM_STR);
$stmt->bindValue(':buying_process', $buying_process, PDO::PARAM_STR);
$stmt->bindValue(':sales_process', $sales_process, PDO::PARAM_STR);
$stmt->bindValue(':business_stage', $business_stage, PDO::PARAM_STR);
$stmt->bindValue(':result_type', $result_type, PDO::PARAM_STR);
$stmt->bindValue(':scores', $scores, PDO::PARAM_STR);


// 3. SQL実行
try {
    $stmt->execute();
} catch (PDOException $e) {
    exit('SQLError:' . $e->getMessage());
}



// 4. 実行後の処理

$messages = [
    '戦略的販売代理店型' =>
        '重点代理店を選定し、個社別の協業提案を進める戦略が適しています。',

    '分散型販売代理店モデル' =>
        '標準化された販売モデルを活用し、多数の法人代理店への展開を検討しましょう。',

    '専門家・紹介パートナー型' =>
        '専門家や法人・個人のパートナーから顧客紹介を獲得する戦略を検討しましょう。',

    '顧客リファラル型' =>
        '既存顧客からの紹介を促進する戦略を検討しましょう。顧客基盤や満足度の追加確認も必要です。',

    '共同提案・アライアンス型' =>
        '他社の商材やサービスとの組み合わせによる共同提案を検討しましょう。',

    '直販優先型' =>
        '現段階ではパートナー開拓の本格展開よりも、自社での販売モデルの確立を優先しましょう。',

    '複数戦略を並行検討' =>
        '複数の戦略が同点です。追加の分析によって優先順位を判断しましょう。'
];

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>診断結果 | Partner Channel Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">

    <h1>Partner Channel Finder</h1>
    <h2>パートナーチャネル適性診断結果</h2>

    <p>貴社に推奨する戦略は</p>

    <h2><?= htmlspecialchars($result_type, ENT_QUOTES, 'UTF-8') ?></h2>

    <p><?= htmlspecialchars($messages[$result_type], ENT_QUOTES, 'UTF-8') ?></p>

    <h3>チャネル別参考スコア</h3>

 <?php foreach ($points as $type => $point): ?>

    <div class="score-item">

        <div class="score-label">
            <span>
                <?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>
            </span>

            <strong><?= $point ?>点</strong>
        </div>

        <div class="score-track">
            <div class="score-bar"
                 style="width: <?= $point / 15 * 100 ?>%;">
            </div>
        </div>

    </div>

<?php endforeach; ?>

    <p>診断結果をデータベースに保存しました。</p>

    <p><a href="index.php">もう一度診断する</a></p>
    <p><a href="select.php">診断履歴を見る</a></p>

    </div>
</body>
</html>

