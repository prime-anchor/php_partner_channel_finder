
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Channel Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">

    <h1>Partner Channel Finder</h1>
    <h2>パートナーチャネル適性診断</h2>
    <p>5つの質問から、貴社に適したパートナー戦略を診断します。</p>

    <form method="POST" action="insert.php">

        <h3>Q1. 主な販売対象はどのような企業ですか？</h3>
        <label><input type="radio" name="target" value="大企業" required> 大企業が中心</label><br>
        <label><input type="radio" name="target" value="中堅企業"> 中堅企業が中心</label><br>
        <label><input type="radio" name="target" value="中小企業"> 中小企業・小規模事業者が中心</label><br>
        <label><input type="radio" name="target" value="規模問わず"> 企業規模を問わず幅広い</label><br>

        <h3>Q2. 顧客1社あたりの年間売上はどの程度ですか？</h3>
        <label><input type="radio" name="contract_value" value="10万円未満" required> 10万円未満</label><br>
        <label><input type="radio" name="contract_value" value="10〜50万円"> 10万円以上〜50万円未満</label><br>
        <label><input type="radio" name="contract_value" value="50〜300万円"> 50万円以上〜300万円未満</label><br>
        <label><input type="radio" name="contract_value" value="300万円以上"> 300万円以上</label><br>

        <h3>Q3. 顧客が購入する際、どのような判断が重要ですか？</h3>
        <label><input type="radio" name="buying_process" value="機能・価格比較" required> 顧客自身による情報収集・機能や価格の比較</label><br>
        <label><input type="radio" name="buying_process" value="第三者の推奨"> 信頼できる取引先・専門家からの推奨</label><br>
        <label><input type="radio" name="buying_process" value="個別提案"> 営業担当者による課題の整理・個別提案</label><br>
        <label><input type="radio" name="buying_process" value="一体的な検討"> 他のシステムやサービスの導入に伴う一体的な検討</label><br>

        <h3>Q4. 営業プロセスはどの程度標準化されていますか？</h3>
        <label><input type="radio" name="sales_process" value="商品説明" required> 商品説明や価格提示だけで販売できる</label><br>
        <label><input type="radio" name="sales_process" value="定型提案"> 基本的なヒアリングと定型的な提案で販売できる</label><br>
        <label><input type="radio" name="sales_process" value="個別提案"> 顧客ごとの課題分析や個別提案が必要</label><br>
        <label><input type="radio" name="sales_process" value="高度な専門性"> 高度な専門知識や技術検証を伴う提案が必要</label><br>

        <h3>Q5. 現在どのような事業段階にありますか？</h3>
        <label><input type="radio" name="business_stage" value="市場検証" required> 顧客ニーズや市場適合性を検証している段階</label><br>
        <label><input type="radio" name="business_stage" value="販売方法未確立"> 受注実績はあるが、販売方法は未確立</label><br>
        <label><input type="radio" name="business_stage" value="販売方法確立"> 特定の顧客層に対する販売方法が確立</label><br>
        <label><input type="radio" name="business_stage" value="販路拡大"> 販売方法が確立し、さらなる販路拡大を目指す段階</label><br>

        <br>
        <button type="submit">診断する</button>

    </form>

    </div>
</body>
</html>
