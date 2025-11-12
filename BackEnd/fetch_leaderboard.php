<?php
require 'config.php';
// Fetch leaderboard data from the database
// This script retrieves the leaderboard data from the database and formats it for display.
$sql = "SELECT username, time FROM leaderboard ORDER BY time ASC";
$result = $conn->query($sql);

$leaderboard = [];
$rank = 1;

while ($row = $result->fetch_assoc()) {
    $minutes = floor($row['time'] / 60);
    $seconds = $row['time'] % 60;
    $formattedTime = sprintf('%02d:%02d', $minutes, $seconds);
    
    $row['time'] = $formattedTime;
    $row['rank'] = $rank++;
    $leaderboard[] = $row;
}

header('Content-Type: application/json');
echo json_encode($leaderboard);

$conn->close();
?>
