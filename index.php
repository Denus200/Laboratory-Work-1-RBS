<?php
include 'db.php';

try {
    $sqlProjects = "SELECT name FROM project"; 
    $projects = $dbh->query($sqlProjects)->fetchAll(PDO::FETCH_ASSOC);

    $sqlChiefs = "SELECT chief FROM department";
    $chiefs = $dbh->query($sqlChiefs)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Помилка БД: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота 1</title>
    <style>
        body {
            background-color: #f4f4f4;
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 50px;
            display: flex;
            justify-content: center;
        }
        .container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .card {
            background: #fff;
            padding: 40px 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            width: 320px;
            text-align: center;
            box-sizing: border-box;
        }
        .card h3 {
            font-size: 16px;
            margin-top: 0;
            margin-bottom: 25px;
            font-weight: normal;
        }
        select, input {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            color: #555;
            font-family: inherit;
        }
        button {
            background-color: #ffa500;
            color: white;
            border: none;
            padding: 10px;
            width: 150px;
            cursor: pointer;
            font-size: 16px;
            font-family: inherit;
        }
        button:hover {
            background-color: #e59400;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h3>Кількість співробітників відділу обраного керівника</h3>
        <form action="task3.php" method="GET">
            <select name="chief_name" required>
                <option value="" disabled selected>Оберіть керівника</option>
                <?php foreach($chiefs as $c): ?>
                    <option value="<?= htmlspecialchars($c['chief']) ?>"><?= htmlspecialchars($c['chief']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Показати</button>
        </form>
    </div>

    <div class="card">
        <h3>Загальний час роботи над обраним проєктом</h3>
        <form action="task2.php" method="GET">
            <select name="project_name" required>
                <option value="" disabled selected>Оберіть проєкт</option>
                <?php foreach($projects as $p): ?>
                    <option value="<?= htmlspecialchars($p['name']) ?>"><?= htmlspecialchars($p['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Показати</button>
        </form>
    </div>

    <div class="card">
        <h3>Інформація про виконані завдання за обраним проєктом на зазначену дату</h3>
        <form action="task1.php" method="GET">
            <select name="project_name" required>
                <option value="" disabled selected>Оберіть проєкт</option>
                <?php foreach($projects as $p): ?>
                    <option value="<?= htmlspecialchars($p['name']) ?>"><?= htmlspecialchars($p['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="date" name="task_date" value="2019-04-10" required>
            <button type="submit">Показати</button>
        </form>
    </div>
</div>

</body>
</html>