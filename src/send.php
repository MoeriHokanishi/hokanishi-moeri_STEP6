<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$name = $_POST["name"];
$companyName = $_POST["companyName"];
$email = $_POST["email"];
$age = $_POST["age"];
$message = $_POST["message"];

$to = $email;
$subject = "お問い合わせ";

$body = "名前：" . $name . "\n";
$body .= "会社名：" . $companyName . "\n";
$body .= "メール：" . $email . "\n";
$body .= "年齢：" . $age . "\n";
$body .= "お問い合わせ内容：" . $message;

$result = mail(
    $to,
    $subject,
    $body
);

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム-送信完了画面</title>
</head>
<body>
    <h1>お問い合わせフォーム-送信完了画面</h1>

<?php
    if ($result) {
        echo "お問い合わせが送信されました。ありがとうございます！";
    } else {
        echo "送信に失敗しました。";
    }
?>
    <p><a href="contact.php">お問い合わせフォームに戻る</a></p><br>

</body>
</html>

