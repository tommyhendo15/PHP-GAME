<?php
// |Agent|2|
// Start the session at the very top so we can track the player's login status
session_start(); 

// This function adds a new player's save data into our JSON file
function savePlayerData($newEntry) {
    $filename = 'players_data.json';

    // 1. Open the file and turn the text into a PHP list (array)
    // If the file is empty, it creates an empty list [] instead
    $currentData = json_decode(file_get_contents($filename), true) ?: [];

    // 2. Add the new player's information to the end of that list
    $currentData[] = $newEntry; 

    // 3. Turn the list back into text and save it back into the file
    // JSON_PRETTY_PRINT makes the file easy for humans to read
    file_put_contents($filename, json_encode($currentData, JSON_PRETTY_PRINT));
} // <--- THIS WAS THE MISSING PIECE! It closes savePlayerData.

// This function searches the JSON file to see if a specific player name exists
function findByUsername($username) {
    $filename = 'players_data.json';

    // 1. Read the player list from the file
    $jsonData = file_get_contents($filename);
    $players = json_decode($jsonData, true) ?: [];

    // 2. Use a loop to check every single player in that list
    foreach ($players as $player) {
        // 3. If the name in the file matches the name typed in the box...
        if ($player['playerName'] === $username) {
            // ...send that player's data back to the login processor
            return $player;
        }
    }

    // 4. If we check everyone and find no match, we return null (nothing)
    return null;
} 
?>