<?php
include 'config.php';

// This script handles user registration and login for the Escape Room application.
// It checks if the user is already registered, and if not, it registers them.
if(isset($_POST['signUp'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password=md5($password);

    $checkEmail="SELECT * From users where email = '$email'";
    $result=$conn->query($checkEmail);
    if($result->num_rows>0){
        header("Location: ../signinPage/log.php?error=email_exists");
        exit();
        }
    else{
        $insertQuery="INSERT INTO users(username, email, password)
            VALUES('$username', '$email', '$password')";
        if($conn->query($insertQuery)==TRUE){
            header("location: ../signinPage/log.php?success=registered");
        }
        else{
            echo "Error:".$conn->error;
        }
}
}

if(isset($_POST['signIn'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password=md5($password);

    $sql="SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result=$conn->query($sql);
    if($result->num_rows>0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['username']=$row['username'];
        header("location: ../indexPage/index.php");
        exit();
    }
    else{
        header("Location: ../signinPage/log.php?error=invalid_credentials");
        exit();    
    }
}

?>
