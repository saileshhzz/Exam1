<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO exam_players (player_name) VALUES (:player_name)");
    $stmt->execute([
        ':player_name' => $_POST['player_name'],
    ]);

    $player_id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO exam_cities (player_id, city_name) VALUES (:player_id, :city_name)");
    $stmt->execute([
        ':player_id' => $player_id,
        ':city_name' => $_POST['city_name'],
    ]);

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Player</title>
    <link rel="stylesheet" href="exam.css">
</head>
<body>
    <h1>Add Player</h1>

    <form method="post">
        <input type="text" name="player_name" placeholder="Player Name" required>
        <input type="text" name="city_name" placeholder="City Name" required>
        <button type="submit">Add Player</button>
    </form>
</body>
</html>