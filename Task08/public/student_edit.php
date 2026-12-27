<?php
require __DIR__ . '/db.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lastName = trim($_POST['last_name'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $groupId = (int)($_POST['group_id'] ?? 0);
    $specialtyId = (int)($_POST['specialty_id'] ?? 0);

    if ($id > 0 && $lastName !== '' && $firstName !== '' && $groupId > 0 && $specialtyId > 0) {
        $stmt = $pdo->prepare("UPDATE students SET last_name = ?, first_name = ?, group_id = ?, specialty_id = ? WHERE id = ?");
        $stmt->execute([$lastName, $firstName, $groupId, $specialtyId, $id]);
        header('Location: index.php');
        exit;
    }
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

$groups = $pdo->query("SELECT * FROM groups ORDER BY name")->fetchAll();
$specialties = $pdo->query("SELECT * FROM specialties ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать студента</title>
</head>
<body>
<h1>Редактировать студента</h1>
<?php if ($student): ?>
<form method="post">
    <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
    <p>Фамилия: <input type="text" name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" required></p>
    <p>Имя: <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required></p>
    <p>Группа (переключатель):
        <select name="group_id" required>
            <?php foreach ($groups as $g): ?>
                <option value="<?= (int)$g['id'] ?>" <?php if ((int)$student['group_id'] === (int)$g['id']): ?>selected<?php endif; ?>>
                    <?= htmlspecialchars($g['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Направление:
        <select name="specialty_id" required>
            <?php foreach ($specialties as $sp): ?>
                <option value="<?= (int)$sp['id'] ?>" <?php if ((int)$student['specialty_id'] === (int)$sp['id']): ?>selected<?php endif; ?>>
                    <?= htmlspecialchars($sp['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <button type="submit">Обновить</button>
    <a href="index.php">Назад</a>
</form>
<?php else: ?>
    <p>Студент не найден.</p>
<?php endif; ?>
</body>
</html>