<?php
include 'db.php';

$chief_name = $_GET['chief_name'];

$sql = "SELECT COUNT(worker.ID_WORKER) as worker_count 
        FROM worker 
        JOIN department ON worker.FID_DEPARTMENT = department.ID_DEPARTMENT 
        WHERE department.chief = ?";

$stmt = $dbh->prepare($sql);
$stmt->execute([$chief_name]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<div style='font-family: serif; text-align: center; margin-top: 50px;'>";
echo "<h2>Шеф: " . htmlspecialchars($chief_name) . "</h2>";
echo "<p>Количество сотрудников в подчинении: <b>" . ($row['worker_count'] ?? 0) . "</b></p>";
echo "<br><a href='index.php' style='color: orange;'>Вернуться назад</a>";
echo "</div>";