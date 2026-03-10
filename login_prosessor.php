<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['username'])) {
    $username = trim($_POST['username']);
    $player = findByUsername($username);

    if (!$player) {
        // Create new account if not found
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

    $_SESSION['player'] = $player;
    header("Location: game.php"); // Redirects to game.php in same folder
    exit();
}