<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lastName = trim($_POST['last_name'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $groupId = (int)($_POST['group_id'] ?? 0);
    $specialtyId = (int)($_POST['specialty_id'] ?? 0);

    if ($lastName !== '' && $firstName !== '' && $groupId > 0 && $specialtyId > 0) {
        $stmt = $pdo->prepare("INSERT INTO students (last_name, first_name, group_id, specialty_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$lastName, $firstName, $groupId, $specialtyId]);
        header('Location: index.php');
        exit;
    }
}

$groups = $pdo->query("SELECT * FROM groups ORDER BY name")->fetchAll();
$specialties = $pdo->query("SELECT * FROM specialties ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить студента</title>
</head>
<body>
<h1>Добавить студента</h1>
<form method="post">
    <p>Фамилия: <input type="text" name="last_name" required></p>
    <p>Имя: <input type="text" name="first_name" required></p>
    <p>Группа (переключатель):
        <select name="group_id" required>
            <?php foreach ($groups as $g): ?>
                <option value="<?= (int)$g['id'] ?>"><?= htmlspecialchars($g['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Направление:
        <select name="specialty_id" required>
            <?php foreach ($specialties as $sp): ?>
                <option value="<?= (int)$sp['id'] ?>"><?= htmlspecialchars($sp['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <button type="submit">Сохранить</button>
    <a href="index.php">Назад</a>
</form>
</body>
</html>