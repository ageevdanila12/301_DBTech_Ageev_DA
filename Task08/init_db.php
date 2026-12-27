<?php
$dbPath = __DIR__ . '/data/database.sqlite';
if (file_exists($dbPath)) {
    unlink($dbPath);
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("
CREATE TABLE groups (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE specialties (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE disciplines (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    specialty_id INTEGER NOT NULL,
    course INTEGER NOT NULL,
    FOREIGN KEY (specialty_id) REFERENCES specialties(id)
);

CREATE TABLE students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    last_name TEXT NOT NULL,
    first_name TEXT NOT NULL,
    group_id INTEGER NOT NULL,
    specialty_id INTEGER NOT NULL,
    FOREIGN KEY (group_id) REFERENCES groups(id),
    FOREIGN KEY (specialty_id) REFERENCES specialties(id)
);

CREATE TABLE exams (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_id INTEGER NOT NULL,
    discipline_id INTEGER NOT NULL,
    exam_date TEXT NOT NULL,
    grade INTEGER NOT NULL CHECK(grade BETWEEN 2 AND 5),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (discipline_id) REFERENCES disciplines(id)
);
");

$groups = ['ИС-21', 'ИС-22', 'ПИ-21', 'ПИ-22'];
$stmt = $pdo->prepare("INSERT INTO groups (name) VALUES (?)");
foreach ($groups as $g) $stmt->execute([$g]);

$specialties = ['Информационные системы и программирование', 'Прикладная информатика'];
$stmt = $pdo->prepare("INSERT INTO specialties (name) VALUES (?)");
foreach ($specialties as $s) $stmt->execute([$s]);

$disciplines = [
    ['Основы программирования', 1, 1],
    ['Базы данных', 2, 1],
    ['Веб-разработка на PHP', 3, 1],
    ['Проектирование ИС', 4, 1],
    ['Математический анализ', 1, 2],
    ['Алгоритмы и структуры данных', 2, 2],
    ['Корпоративные системы', 3, 2],
    ['Управление IT-проектами', 4, 2],
];
$stmt = $pdo->prepare("INSERT INTO disciplines (name, course, specialty_id) VALUES (?, ?, ?)");
foreach ($disciplines as $d) $stmt->execute($d);

$students = [
    ['Иванов', 'Иван', 1, 1],
    ['Петров', 'Петр', 1, 1],
    ['Сидорова', 'Анна', 2, 1],
    ['Смирнов', 'Алексей', 3, 2],
    ['Кузнецова', 'Мария', 4, 2],
];
$stmt = $pdo->prepare("INSERT INTO students (last_name, first_name, group_id, specialty_id) VALUES (?, ?, ?, ?)");
foreach ($students as $st) $stmt->execute($st);

$exams = [
    [1, 1, '2023-06-10', 5],
    [1, 2, '2024-06-15', 4],
    [1, 3, '2025-06-20', 5],
    [2, 1, '2023-06-11', 3],
    [3, 1, '2023-06-12', 4],
    [4, 5, '2023-06-14', 5],
    [5, 6, '2024-06-18', 4],
];
$stmt = $pdo->prepare("INSERT INTO exams (student_id, discipline_id, exam_date, grade) VALUES (?, ?, ?, ?)");
foreach ($exams as $e) $stmt->execute($e);

echo "Database initialized successfully at: $dbPath\n";