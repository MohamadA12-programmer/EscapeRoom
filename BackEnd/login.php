<?php
session_start();
include_once 'config.php'; // Your database connection file

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple validation
    if (!empty($username) && !empty($password)) {
        // Securely query the database for the user
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username); // "s" means string
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Verify password
            if (password_verify($password, $row['password'])) {
                // Password is correct, set session
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];

                // Redirect to home page
                header("Location: ../indexPage/index.html"); // Or wherever you want the user to go
                exit();
            } else {
                echo "Invalid password";
            }
        } else {
            echo "No user found with that username.";
        }
    } else {
        echo "Please enter both username and password.";
    }
}
?>
