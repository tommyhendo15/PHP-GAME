<?php
session_start();
$jsonPath = __DIR__ . '/data/players.json';

// Function 1: Load all players from JSON
function getAllPlayers() {
    global $jsonPath;
    if (!file_exists($jsonPath)) return [];
    $data = file_get_contents($jsonPath);
    return json_decode($data, true) ?: [];
}

// Function 2: Save or Update a player
function savePlayerData($playerObj) {
    global $jsonPath;
    $players = getAllPlayers();
    $found = false;

    foreach ($players as &$p) {
        if ($p['playerName'] === $playerObj['playerName']) {
            $p = $playerObj; // Update existing
            $found = true;
            break;
        }
    }

    if (!$found) {
        $players[] = $playerObj; // Add new
    }

    file_put_contents($jsonPath, json_encode($players, JSON_PRETTY_PRINT));
}

// Function 3: Find a specific player by name
function findByUsername($name) {
    $players = getAllPlayers();
    foreach ($players as $p) {
        if (strtolower($p['playerName']) === strtolower($name)) return $p;
    }
    return null;
}
?>