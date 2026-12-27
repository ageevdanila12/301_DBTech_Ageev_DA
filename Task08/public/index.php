<?php
require __DIR__ . '/db.php';

$groupFilter = isset($_GET['group_id']) ? (int)$_GET['group_id'] : 0;

$groups = $pdo->query("SELECT * FROM groups ORDER BY name")->fetchAll();

if ($groupFilter > 0) {
    $stmt = $pdo->prepare("
        SELECT s.id, s.last_name, s.first_name, g.name AS group_name
        FROM students s
        JOIN groups g ON s.group_id = g.id
        WHERE s.group_id = ?
        ORDER BY g.name, s.last_name
    ");
    $stmt->execute([$groupFilter]);
} else {
    $stmt = $pdo->query("
        SELECT s.id, s.last_name, s.first_name, g.name AS group_name
        FROM students s
        JOIN groups g ON s.group_id = g.id
        ORDER BY g.name, s.last_name
    ");
}
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список студентов</title>
</head>
<body>
<h1>Список студентов</h1>

<form method="get" action="index.php">
    <label for="group_id">Фильтр по группе:</label>
    <select name="group_id" id="group_id">
        <option value="0">Все группы</option>
        <?php foreach ($groups as $g): ?>
            <option value="<?= htmlspecialchars((string)$g['id']) ?>" <?php if ($groupFilter === (int)$g['id']): ?>selected<?php endif; ?>>
                <?= htmlspecialchars($g['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Применить</button>
</form>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Группа</th>
            <th>Фамилия</th>
            <th>Имя</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $st): ?>
            <tr>
                <td><?= htmlspecialchars($st['group_name']) ?></td>
                <td><?= htmlspecialchars($st['last_name']) ?></td>
                <td><?= htmlspecialchars($st['first_name']) ?></td>
                <td>
                    <a href="student_edit.php?id=<?= (int)$st['id'] ?>">Редактировать</a> |
                    <a href="student_delete.php?id=<?= (int)$st['id'] ?>">Удалить</a> |
                    <a href="exams.php?student_id=<?= (int)$st['id'] ?>">Результаты экзаменов</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><a href="student_add.php">Добавить студента</a></p>
</body>
</html>