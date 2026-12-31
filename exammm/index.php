<?php
require 'connect.php';

$sql = "SELECT exam_players.player_id, exam_players.player_name, exam_cities.city_name
        FROM exam_players
        INNER JOIN exam_cities ON exam_players.player_id = exam_cities.player_id";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$exam_players = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Players Info</title>
    <link rel="stylesheet" href="exam.css">
</head>
<body>
    <h1>Players</h1>
    <a href="add.php">Add player</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Player Name</th>
            <th>City</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($exam_players as $player): ?>
        <tr>
            <td><?= htmlspecialchars($player['player_id']) ?></td>
            <td><?= htmlspecialchars($player['player_name']) ?></td>
            <td><?= htmlspecialchars($player['city_name']) ?></td>
            <td>
                <a href="edit.php?player_id=<?= htmlspecialchars($player['player_id']) ?>">Edit</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>