<?php
require __DIR__ . '/db.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$studentId = (int)($_GET['student_id'] ?? $_POST['student_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $examDate = $_POST['exam_date'] ?? '';
    $grade = (int)($_POST['grade'] ?? 0);
    if ($id > 0 && $examDate !== '' && $grade >= 2 && $grade <= 5) {
        $stmt = $pdo->prepare("UPDATE exams SET exam_date = ?, grade = ? WHERE id = ?");
        $stmt->execute([$examDate, $grade, $id]);
        header('Location: exams.php?student_id=' . $studentId);
        exit;
    }
}

$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
$stmt->execute([$id]);
$exam = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать экзамен</title>
</head>
<body>
<h1>Редактировать результат экзамена</h1>
<?php if ($exam): ?>
<form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="student_id" value="<?= $studentId ?>">
    <p>Дата сдачи: <input type="date" name="exam_date" value="<?= htmlspecialchars($exam['exam_date']) ?>" required></p>
    <p>Оценка:
        <select name="grade" required>
            <?php foreach ([5, 4, 3, 2] as $g): ?>
                <option value="<?= $g ?>" <?php if ((int)$exam['grade'] === $g): ?>selected<?php endif; ?>><?= $g ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <button type="submit">Сохранить</button>
    <a href="exams.php?student_id=<?= $studentId ?>">Назад</a>
</form>
<?php else: ?>
    <p>Экзамен не найден.</p>
<?php endif; ?>
</body>
</html>