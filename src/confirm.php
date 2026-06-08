
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
</head>
<body>

<?php

$name = $_POST['name'];
$age = $_POST['age'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$question = $_POST['question'];
$gender = $_POST['gender'];

$error = "";

if (!preg_match('/^[ぁ-んァ-ヶー一-龠a-zA-Z]+$/u', $name)) {
    $error .= "名前はひらがな、カタカナ、漢字、英字のみ使用できます。<br>";
}

if ($age < 0 || $age > 150) {
    $error .= "年齢は0から150の間で入力してください。<br>";
}

if (!preg_match('/^[0-9-]+$/', $phone)) {
    $error .= "電話番号は半角数字とハイフンのみ使用できます。<br>";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error .= "メールアドレスの形式が正しくありません。<br>";
}

if (!preg_match('/^[ぁ-んァ-ヶー一-龠a-zA-Z0-9-]+$/u', $address)) {
    $error .= "住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます。<br>";
}

if ($error != "") {
    echo $error;
} else {

    echo "名前：" . $name . "<br>";
    echo "年齢：" . $age . "<br>";
    echo "電話番号：" . $phone . "<br>";
    echo "メールアドレス：" . $email . "<br>";
    echo "住所：" . $address . "<br>";
    echo "質問：" . $question . "<br>";
    echo "性別：" . $gender . "<br>";
}

?>

</body>
</html>