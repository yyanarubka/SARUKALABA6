<?php
session_start();
require_once __DIR__ . '/functions.php';

if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

if (isset($_GET["delete"])) {
    deleteResponse((int)$_GET["delete"]);
    header("Location: admin.php");
    exit;
}

if (isset($_GET["export"])) {
    $rows = fetchAllResponses();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="sakura_travel_surveys.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($out, ['ID', 'Дата і час', "Ім'я", 'Email', 'Локація цвітіння', 'Формат відпочинку', 'Улюблений розділ сайту', 'Ідея для порталу']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['id'], $r['submitted_at'], $r['name'], $r['email'], $r['city_spot'], $r['season_activity'], $r['site_section'], $r['photo_style']]);
    }
    fclose($out);
    exit;
}

$responses = fetchAllResponses();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Відповіді користувачів (Адмін-панель)</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 30px; background-color: #fff5f8; color: #4a152b; }
        .panel { max-width: 1020px; margin: 0 auto; background: #fff; padding: 24px; border: 1px solid #fbcfe8; border-radius: 12px; }
        h1 { margin-top: 0; color: #831843; border-bottom: 2px solid #f472b6; padding-bottom: 8px; font-size: 22px; }
        .bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px; }
        .btn { background: #db2777; color: #fff; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-weight: 600; font-size: 14px; }
        .btn-del { background: #be123c; padding: 6px 10px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #9d174d; color: #fff; padding: 10px; text-align: left; }
        td { border-bottom: 1px solid #fbcfe8; padding: 10px; }
    </style>
</head>
<body>
<div class="panel">
    <h1>Відповіді користувачів (Адмін-панель)</h1>
    <div class="bar">
        <span>Адміністратор: <strong>admin</strong> | Всього записів: <strong><?php echo count($responses); ?></strong></span>
        <div>
            <a class="btn" href="admin.php?export=1">Експортувати (CSV)</a>
            <a class="btn" href="survey.php">До анкети</a>
            <a class="btn btn-del" href="admin.php?logout=1">Вийти</a>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата і час</th>
                <th>Ім'я</th>
                <th>Email</th>
                <th>Локація</th>
                <th>Відпочинок</th>
                <th>Розділ сайту</th>
                <th>Новий розділ</th>
                <th>Дія</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($responses as $row): ?>
            <tr>
                <td><?php echo (int)$row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['submitted_at']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['city_spot']); ?></td>
                <td><?php echo htmlspecialchars($row['season_activity']); ?></td>
                <td><?php echo htmlspecialchars($row['site_section']); ?></td>
                <td><?php echo htmlspecialchars($row['photo_style']); ?></td>
                <td><a class="btn btn-del" href="admin.php?delete=<?php echo (int)$row['id']; ?>">Видалити</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>