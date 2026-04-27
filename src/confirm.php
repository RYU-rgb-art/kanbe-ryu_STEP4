<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
</head>
<body>
    <h1>入力内容確認</h1>
    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $question = $_POST['question'];
    $gender = $_POST['gender'];

    $errors = [];

    // 名前
    if (!preg_match('/^[ぁ-んァ-ン一-龥a-zA-Z]+$/u', $name)) {
        $errors[] = "名前はひらがな、カタカナ、漢字、英字のみで入力してください。";
    }

    // 年齢
    if (!is_numeric($age) || $age < 0 || $age > 150) {
        $errors[] = "年齢は0〜150で入力してください";
    }

    // 電話番号
    if (!preg_match('/^[0-9-]+$/', $phone)) {
        $errors[] = "電話番号は半角数字とハイフンのみで入力してください。";
    }

    // メール
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "メールアドレスの形式が正しくありません";
    }

    // 住所
    if (!preg_match('/^[ぁ-んァ-ン一-龥a-zA-Z0-9\-]+$/u', $address)) {
        $errors[] = "住所はひらがな、カタカナ、漢字、英字、数字、ハイフンで入力してください。";
    }

    // エラー表示　※エラーを一旦ためて、最後にまとめて表示
    if (!empty($errors)) {
        foreach ($errors as $e) {
            echo "<p style='color:red;'>$e</p>";
        }
        echo "<a href='form.php'>戻る</a>";

    } else {
        // 正常時
        echo "<p>名前: " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>年齢: " . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>電話番号: " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>メールアドレス: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>住所: " . htmlspecialchars($address, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>質問: " . nl2br(htmlspecialchars($question, ENT_QUOTES, 'UTF-8')) . "</p>";
        echo "<p>性別: " . htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') . "</p>";
    }
    } else {
    echo "<p>データが送信されていません。</p>";
    }
    ?>

</body>
</html>
