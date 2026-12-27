<?php
require __DIR__ . '/db.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$studentId = (int)($_GET['student_id'] ?? $_POST['student_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $stmt = $pdo->prepare("DELETE FROM exams WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: exams.php?student_id=' . $studentId);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удалить экзамен</title>
</head>
<body>
<h1>Удалить результат экзамена?</h1>
<form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="student_id" value="<?= $studentId ?>">
    <button type="submit">Удалить</button>
    <a href="exams.php?student_id=<?= $studentId ?>">Отмена</a>
</form>
</body>
</html>