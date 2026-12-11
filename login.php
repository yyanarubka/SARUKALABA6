<?php
session_start();
$error = "";
if (($_SERVER["REQUEST_METHOD"] ?? '') === "POST") {
    $login = trim($_POST["login"] ?? "");
    $password = trim($_POST["password"] ?? "");
    if ($login === "admin" && $password === "sakura2026") {
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_name"] = "admin";
        header("Location: admin.php");
        exit;
    } else {
        $error = "Невірний логін або пароль!";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід адміністратора — Квітуча Сакура</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 30px; background-color: #fff5f8; color: #4a152b; }
        .box { max-width: 420px; margin: 0 auto; background: #fff; padding: 26px; border: 1px solid #fbcfe8; border-radius: 12px; }
        h1 { margin-top: 0; color: #831843; border-bottom: 2px solid #f472b6; padding-bottom: 8px; font-size: 22px; }
        label { display: block; margin-top: 12px; font-weight: bold; color: #9d174d; }
        input { width: 100%; padding: 9px; margin-top: 5px; box-sizing: border-box; border: 1px solid #f472b6; border-radius: 6px; background: #fff5f7; }
        button { margin-top: 18px; padding: 10px 20px; background-color: #db2777; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; font-weight: 600; }
        button:hover { background-color: #be185d; }
        .err { color: #be123c; margin-top: 10px; font-weight: 600; }
        a { display: inline-block; margin-top: 14px; color: #be185d; }
    </style>
</head>
<body>
<div class="box">
    <h1>Вхід адміністратора</h1>
    <?php if ($error !== ""): ?><p class="err"><?php echo $error; ?></p><?php endif; ?>
    <form method="POST">
        <label>Логін:</label>
        <input type="text" name="login" required>
        <label>Пароль:</label>
        <input type="password" name="password" required>
        <button type="submit">Увійти</button>
    </form>
    <a href="survey.php">Повернутися до анкети</a>
</div>
</body>
</html>