<?php
include 'db.php';

$project_name = $_GET['project_name'];

$sql = "SELECT SUM(DATEDIFF(time_end, time_start)) as total_days 
        FROM work 
        JOIN project ON work.FID_PROJECTS = project.ID_PROJECTS 
        WHERE project.name = ?";

$stmt = $dbh->prepare($sql);
$stmt->execute([$project_name]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<div style='font-family: serif; text-align: center; margin-top: 50px;'>";
echo "<h2>Проект: " . htmlspecialchars($project_name) . "</h2>";
$days = $row['total_days'] ?? 0;
echo "<p>Всего затрачено времени: <b>$days дней</b></p>";
echo "<br><a href='index.php' style='color: orange;'>Вернуться назад</a>";
echo "</div>";