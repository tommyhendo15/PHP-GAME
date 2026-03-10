<?php
require_once 'functions.php';

// Safety check: If they aren't logged in, send them back to index.php
if (!isset($_SESSION['player'])) {
    header("Location: index.php");
    exit();
}

$player = $_SESSION['player'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Elemental Descent - Gauntlet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="ui-overlay">
        <h2>Hero: <span id="display-name"><?php echo htmlspecialchars($player['playerName']); ?></span></h2>
        <p>Coins: <span id="display-coins"><?php echo $player['inventoryStats']['coins']; ?></span></p>
    </div>

    <div id="game-container">
        <canvas id="gameCanvas" width="800" height="600"></canvas>
    </div>

    <script>
        // THIS IS THE BRIDGE:
        // We take the PHP array and turn it into a JS Object
        const playerData = <?php echo json_encode($player); ?>;

        console.log("Game Loaded for:", playerData.playerName);
        console.log("Current Attack:", playerData.inventoryStats.attack);

        // Your game logic starts here...
        // Example: function attackEnemy() { ... use playerData.inventoryStats.attack ... }
    </script>

    <br>
    <a href="index.php">Log Out / Quit</a>

</body>
</html>