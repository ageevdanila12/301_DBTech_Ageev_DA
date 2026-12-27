<?php
require __DIR__ . '/db.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT last_name, first_name FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удалить студента</title>
</head>
<body>
<h1>Удалить студента</h1>
<?php if ($student): ?>
    <p>Вы уверены, что хотите удалить студента <?= htmlspecialchars($student['last_name'] . ' ' . $student['first_name']) ?>?</p>
    <form method="post">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button type="submit">Удалить</button>
        <a href="index.php">Отмена</a>
    </form>
<?php else: ?>
    <p>Студент не найден.</p>
<?php endif; ?>
</body>
</html>