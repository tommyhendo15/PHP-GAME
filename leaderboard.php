<?php
// |Agent|1|
// 1. Load the data
$jsonData = file_get_contents('players_data.json');
$players = json_decode($jsonData, true) ?? [];

echo "<h2>Tower Leaderboard</h2>";
echo "<table border='1' style='width:100%; text-align:left;'>";
echo "<tr><th>Player</th><th>Score</th><th>Floor</th></tr>";

// 2. Loop through each player in the list
foreach ($players as $player) {
    echo "<tr>";
    echo "<td>" . $player['playerName'] . "</td>";
    echo "<td>" . $player['score'] . "</td>";
    echo "<td>" . $player['highestLevelReached'] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
<br>
<a href="index.php">Back to Game</a>