<?php
date_default_timezone_set('Europe/Kyiv');

function getDb(): PDO {
    $pdo = new PDO('sqlite:' . __DIR__ . '/sakura_travel_survey.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE TABLE IF NOT EXISTS survey_responses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        submitted_at TEXT NOT NULL,
        name TEXT NOT NULL,
        email TEXT NOT NULL,
        city_spot TEXT,
        season_activity TEXT,
        site_section TEXT,
        photo_style TEXT,
        file_name TEXT
    )");
    return $pdo;
}

function saveSurvey(array $post): array {
    $name = trim($post['name'] ?? '');
    $email = trim($post['email'] ?? '');
    $city_spot = trim($post['city_spot'] ?? '');
    $season_activity = trim($post['season_activity'] ?? '');
    $site_section = trim($post['site_section'] ?? '');
    $photo_style = trim($post['photo_style'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'msg' => 'Будь ласка, введіть коректне ім\'я та Email.'];
    }

    $now = date("d.m.Y H:i:s");
    $fileDate = date("Y-m-d_H-i-s");
    $folder = __DIR__ . "/survey/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $fileName = "answer_" . $fileDate . ".txt";
    $content = "Дата і час надсилання: $now\n";
    $content .= "Ім'я: $name\n";
    $content .= "Email: $email\n\n";
    $content .= "1. Яку локацію цвітіння сакури ви б хотіли відвідати найбільше: $city_spot\n";
    $content .= "2. Який формат весняного відпочинку вам ближчий: $season_activity\n";
    $content .= "3. Який блок сайту «Квітуча Сакура» сподобався вам найбільше: $site_section\n";
    $content .= "4. Який новий розділ варто додати на портал у майбутньому: $photo_style\n";

    file_put_contents($folder . $fileName, $content);

    $pdo = getDb();
    $stmt = $pdo->prepare("INSERT INTO survey_responses (submitted_at, name, email, city_spot, season_activity, site_section, photo_style, file_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$now, $name, $email, $city_spot, $season_activity, $site_section, $photo_style, $fileName]);

    return [
        'ok' => true,
        'msg' => "Дякуємо за участь, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "! Анкету збережено.<br>Дата і час надсилання анкети: " . $now
    ];
}

function fetchAllResponses(): array {
    $pdo = getDb();
    return $pdo->query("SELECT * FROM survey_responses ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
}

function deleteResponse(int $id): void {
    $pdo = getDb();
    $stmt = $pdo->prepare("SELECT file_name FROM survey_responses WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['file_name'])) {
        $path = __DIR__ . "/survey/" . basename($row['file_name']);
        if (is_file($path)) {
            unlink($path);
        }
    }
    $del = $pdo->prepare("DELETE FROM survey_responses WHERE id = ?");
    $del->execute([$id]);
}
?>