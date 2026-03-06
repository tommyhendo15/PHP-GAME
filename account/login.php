<?php
require_once '../functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['username'])) {
    $username = trim($_POST['username']);
    $player = findByUsername($username);

    if (!$player) {
        // First-time player! Create their starting "Save Object"
        $player = [
            "playerName" => $username,
            "score" => 0,
            "highestLevelReached" => 1,
            "dateTime" => time(),
            "inventoryStats" => ["defense" => 5, "attack" => 5, "coins" => 10],
            "earnedAccountUpgrades" => []
        ];
        savePlayerData($player);
    }

    // Store the player data in the session to "Log In"
    $_SESSION['player'] = $player;
    header("Location: ../game.php"); // Send them to the game!
    exit();
}