<?php
require_once __DIR__ . '/functions.php';
$result = "";
if (($_SERVER["REQUEST_METHOD"] ?? '') === "POST") {
    $res = saveSurvey($_POST);
    $result = $res['msg'];
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкета — Весняні локації сакури та портал</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 30px; background-color: #fff5f8; color: #4a152b; }
        .box { max-width: 520px; margin: 0 auto; background: #fff; padding: 26px; border: 1px solid #fbcfe8; border-radius: 12px; box-shadow: 0 6px 20px rgba(157, 23, 77, 0.06); }
        h1 { margin-top: 0; color: #831843; border-bottom: 2px solid #f472b6; padding-bottom: 8px; font-size: 22px; }
        label { display: block; margin-top: 12px; font-weight: bold; color: #9d174d; }
        input, select { width: 100%; padding: 9px; margin-top: 5px; box-sizing: border-box; border: 1px solid #f472b6; border-radius: 6px; background: #fff5f7; color: #4a152b; }
        button { margin-top: 18px; padding: 10px 20px; background-color: #db2777; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; font-weight: 600; }
        button:hover { background-color: #be185d; }
        .success-msg { background-color: #fce7f3; color: #831843; border-left: 4px solid #db2777; padding: 14px; border-radius: 6px; margin-bottom: 15px; }
        .admin-link { display: inline-block; margin-top: 14px; color: #be185d; font-size: 14px; }
    </style>
</head>
<body>
<div class="box">
    <h1>Опитування: Весняні подорожі до сакур та оцінка сайту</h1>
    <?php if ($result !== ""): ?>
        <div class="success-msg">
            <p><?php echo $result; ?></p>
        </div>
    <?php endif; ?>
    <form method="POST" action="">
        <label>Ваше ім'я:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>1. Яку локацію цвітіння сакури ви б хотіли відвідати найбільше?</label>
        <select name="city_spot" required>
            <option value="Парк Уено в Токіо (Японія)">Парк Уено в Токіо (Японія)</option>
            <option value="Алея сакур в Ужгороді (Україна)">Алея сакур в Ужгороді (Україна)</option>
            <option value="Гора Йосіно в Нарі (Японія)">Гора Йосіно в Нарі (Японія)</option>
            <option value="Ботанічний сад у Києві (Україна)">Ботанічний сад у Києві (Україна)</option>
        </select>

        <label>2. Який формат весняного відпочинку під сакурами вам ближчий?</label>
        <select name="season_activity" required>
            <option value="Пікнік із друзями у стилі Ханамі">Пікнік із друзями у стилі Ханамі</option>
            <option value="Вечірня прогулянка Йозакура під ліхтариками">Вечірня прогулянка Йозакура під ліхтариками</option>
            <option value="Весняна фотосесія серед квітучих дерев">Весняна фотосесія серед квітучих дерев</option>
            <option value="Спокійна прогулянка на світанку">Спокійна прогулянка на світанку</option>
        </select>

        <label>3. Який блок сайту «Квітуча Сакура» сподобався вам найбільше?</label>
        <select name="site_section" required>
            <option value="Інтерактивний «Весняний сад сакури»">Інтерактивний «Весняний сад сакури»</option>
            <option value="Картки сортів (Сомей Йосіно, Сідарезакура)">Картки сортів (Сомей Йосіно, Сідарезакура)</option>
            <option value="Цікаві факти у цифрах про цвітіння">Цікаві факти у цифрах про цвітіння</option>
            <option value="Ніжно-рожевий дизайн та оформлення">Ніжно-рожевий дизайн та оформлення</option>
        </select>

        <label>4. Який новий розділ варто додати на портал у майбутньому?</label>
        <select name="photo_style" required>
            <option value="Інтерактивну карту алей сакури в Україні">Інтерактивну карту алей сакури в Україні</option>
            <option value="Календар прогнозу цвітіння по містах">Календар прогнозу цвітіння по містах</option>
            <option value="Фотогалерею відвідувачів порталу">Фотогалерею відвідувачів порталу</option>
            <option value="Рецепти японських весняних солодощів (сакура-моті)">Рецепти японських весняних солодощів (сакура-моті)</option>
        </select>

        <button type="submit">Надіслати</button>
    </form>
    <div>
        <a class="admin-link" href="login.php">Вхід для адміністратора</a> |
        <a class="admin-link" href="index.html">На головну сторінку</a>
    </div>
</div>
</body>
</html>