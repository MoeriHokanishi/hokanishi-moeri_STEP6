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

$errors = [];
if (empty($_POST["name"])){
    $errors["name"] = "エラー：名前の項目が空欄です。入力してください。";
}
if (empty($_POST["companyName"])){
    $errors["companyName"] = "エラー：会社名の項目が空欄です。入力してください。";
}
if (empty($_POST["email"])){
    $errors["email"] = "エラー：メールアドレスの項目が空欄です。入力してください。";
}
if (empty($_POST["age"])){
    $errors["age"] = "エラー：年齢の項目が空欄です。入力してください。";
}
if (empty($_POST["message"])){
    $errors["message"] = "エラー：お問い合わせ内容の項目が空欄です。入力してください。";
}


?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム-確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h2>お問い合わせフォーム-確認画面</h2>
    </header>

<div class="container">

    <div class="side">
        <ul>
            <li><a href="">トップページ</a></li>
            <li><a href="">人気投稿</a></li>
            <li><a href="">エンジニアおすすめ商品</a></li>
            <li><a href="">エンジニアおすすめ記事</a></li>
            <li><a href="">投稿ページ</a></li>
        </ul>
    </div>


    <main>

    <?php
    if (!empty($errors)){
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }

        echo '<button type="button" onclick="history.back()">戻る</button>';

        exit;
    }
    ?>

    <form action="send.php" method="post">
        <table border="3">
            <tr>
                <th>お名前</th>
                <td>
                    <?= htmlspecialchars($name) ?>
                </td>
            </tr>
            <tr>
                <th>会社名</th>
                <td>
                    <?= htmlspecialchars($companyName) ?>
                </td>
            </tr>
            <tr>
                <th>メールアドレス</th>
                <td>
                    <?= htmlspecialchars($email) ?>
                </td>
            </tr>
            <tr>
                <th>年齢</th>
                <td>
                    <?= htmlspecialchars($age) ?>
                </td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td>
                    <?= htmlspecialchars($message) ?>
                </td>
            </tr>
        </table>

        <div class="button-area">
            <input type="submit" value="送信">
            <button type="button" onclick="history.back()">戻る</button>

        </div>

        <input type="hidden" name="name" value="<?= htmlspecialchars($name) ?>">
        <input type="hidden" name="companyName" value="<?= htmlspecialchars($companyName) ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
        <input type="hidden" name="age" value="<?= htmlspecialchars($age) ?>">
        <input type="hidden" name="message" value="<?= htmlspecialchars($message) ?>">
    </form>
    </main>

</div>

    <footer class="footer">
    </footer>


</body>
</html>