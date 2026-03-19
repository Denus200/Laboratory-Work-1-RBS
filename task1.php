<?php
include 'db.php';

$project_name = $_GET['project_name'];
$task_date = $_GET['task_date'];

$sql = "SELECT work.description, work.date 
        FROM work 
        JOIN project ON work.FID_PROJECTS = project.ID_PROJECTS 
        WHERE project.name = ? AND work.date = ?";

$stmt = $dbh->prepare($sql);
$stmt->execute([$project_name, $task_date]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<div style='font-family: serif; text-align: center; margin-top: 50px;'>";
echo "<h2>Задачи по проекту: " . htmlspecialchars($project_name) . " на " . htmlspecialchars($task_date) . "</h2>";

if ($results) {
    foreach ($results as $row) {
        echo "<p>Описание: <b>" . htmlspecialchars($row['description']) . "</b></p>";
    }
} else {
    echo "<p>На эту дату задач нет.</p>";
}
echo "<br><a href='index.php' style='color: orange;'>Вернуться назад</a>";
echo "</div>";