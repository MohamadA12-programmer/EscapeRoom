<?php
session_start();
session_destroy();
header("Location: ../indexPage/index.html"); // Redirect to home page
exit();
?>
