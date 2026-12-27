<?php
require __DIR__ . '/db.php';

$studentId = (int)($_GET['student_id'] ?? 0);

$stmt = $pdo->prepare("SELECT last_name, first_name, specialty_id FROM students WHERE id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $student) {
    $disciplineId = (int)($_POST['discipline_id'] ?? 0);
    $examDate = $_POST['exam_date'] ?? '';
    $grade = (int)($_POST['grade'] ?? 0);

    if ($disciplineId > 0 && $examDate !== '' && $grade >= 2 && $grade <= 5) {
        $ins = $pdo->prepare("INSERT INTO exams (student_id, discipline_id, exam_date, grade) VALUES (?, ?, ?, ?)");
        $ins->execute([$studentId, $disciplineId, $examDate, $grade]);
        header('Location: exams.php?student_id=' . $studentId);
        exit;
    }
}

$disciplines = [];
if ($student) {
    $discStmt = $pdo->prepare("SELECT * FROM disciplines WHERE specialty_id = ? ORDER BY course, name");
    $discStmt->execute([$student['specialty_id']]);
    $disciplines = $discStmt->fetchAll();
}

$examStmt = $pdo->prepare("
    SELECT e.id, d.name AS discipline, d.course, e.exam_date, e.grade
    FROM exams e
    JOIN disciplines d ON e.discipline_id = d.id
    WHERE e.student_id = ?
    ORDER BY e.exam_date ASC
");
$examStmt->execute([$studentId]);
$exams = $examStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результаты экзаменов</title>
</head>
<body>
<h1>Результаты экзаменов студента: <?= htmlspecialchars($student['last_name'] . ' ' . $student['first_name']) ?></h1>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Курс</th>
            <th>Дисциплина</th>
            <th>Дата</th>
            <th>Оценка</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($exams as $ex): ?>
            <tr>
                <td><?= (int)$ex['course'] ?></td>
                <td><?= htmlspecialchars($ex['discipline']) ?></td>
                <td><?= htmlspecialchars($ex['exam_date']) ?></td>
                <td><?= (int)$ex['grade'] ?></td>
                <td>
                    <a href="exam_edit.php?id=<?= (int)$ex['id'] ?>&student_id=<?= $studentId ?>">Редактировать</a> |
                    <a href="exam_delete.php?id=<?= (int)$ex['id'] ?>&student_id=<?= $studentId ?>">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Добавить результат экзамена</h2>
<form method="post">
    <p>Дисциплина (по направлению и курсу):
        <select name="discipline_id" required>
            <?php foreach ($disciplines as $d): ?>
                <option value="<?= (int)$d['id'] ?>">
                    Курс <?= (int)$d['course'] ?> — <?= htmlspecialchars($d['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Дата сдачи: <input type="date" name="exam_date" required></p>
    <p>Оценка:
        <select name="grade" required>
            <option value="5">5</option>
            <option value="4">4</option>
            <option value="3">3</option>
            <option value="2">2</option>
        </select>
    </p>
    <button type="submit">Добавить</button>
    <a href="index.php">К списку студентов</a>
</form>
</body>
</html>