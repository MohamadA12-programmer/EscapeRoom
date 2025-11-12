<?php
session_start();
require 'config.php';

// This script handles the submission of scores to the leaderboard for the Escape Room application.
// It checks if the user is logged in, validates the score, and updates the leaderboard accordingly.
// It also ensures that the score is only updated if the new score is better than the old one.
// If the user is not logged in, it returns a 403 error.
if (!isset($_SESSION['username'])) {
    http_response_code(403);
    echo "Not logged in.";
    exit();
}

$username = $_SESSION['username'];
$time = $_POST['time'] ?? '';

if (!$time) {
    http_response_code(400);
    echo "Missing time.";
    exit();
}

$time = floatval($time); // ensure time is numeric

// Check if user already exists
$stmt = $conn->prepare("SELECT time FROM leaderboard WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // User exists, fetch old time
    $row = $result->fetch_assoc();
    $old_time = floatval($row['time']);

    if ($time < $old_time) {
        // New time is better, update it
        $update = $conn->prepare("UPDATE leaderboard SET time = ? WHERE username = ?");
        $update->bind_param("ds", $time, $username);
        if ($update->execute()) {
            echo "Better time! Score updated.";
        } else {
            http_response_code(500);
            echo "Failed to update score.";
        }
    } else {
        // New time is worse, do nothing
        echo "Score not improved. Not saved.";
    }
} else {
    // New user, insert new score
    $insert = $conn->prepare("INSERT INTO leaderboard (username, time) VALUES (?, ?)");
    $insert->bind_param("sd", $username, $time);
    if ($insert->execute()) {
        echo "New score saved.";
    } else {
        http_response_code(500);
        echo "Failed to save score.";
    }
}

$conn->close();
?>
