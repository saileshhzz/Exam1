<?php
require 'connect.php';

$player_id = $_GET['player_id'] ?? null;
if (!$player_id) {
    exit('Invalid player ID.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE exam_players SET player_name = :player_name WHERE player_id = :player_id");
    $stmt->execute([
        ':player_name' => $_POST['player_name'],
        ':player_id'   => $player_id,
    ]);

    $stmt = $pdo->prepare("UPDATE exam_cities SET city_name = :city_name WHERE player_id = :player_id");
    $stmt->execute([
        ':city_name' => $_POST['city_name'],
        ':player_id' => $player_id,
    ]);

    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT exam_players.*, exam_cities.city_name
                       FROM exam_players
                       INNER JOIN exam_cities ON exam_players.player_id = exam_cities.player_id
                       WHERE exam_players.player_id = :player_id");
$stmt->execute([':player_id' => $player_id]);
$player = $stmt->fetch();

if (!$player) {
    exit('Player not found.');
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Player</title>
    <link rel="stylesheet" href="exam.css">
</head>
<body>
    <h1>Edit Player</h1>
    <form method="post">
        <input type="text" name="player_name" value="<?= htmlspecialchars($player['player_name']) ?>" required>
        <input type="text" name="city_name" value="<?= htmlspecialchars($player['city_name']) ?>" required>
        <button type="submit">Update</button>
    </form>
</body>
</html>