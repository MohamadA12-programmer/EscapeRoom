<?php
// this script handles user logout for the Escape Room application
// it destroys the session and redirects the user to the index page
session_start();
session_unset();
session_destroy();
header("Location: index.php");
exit();

?>