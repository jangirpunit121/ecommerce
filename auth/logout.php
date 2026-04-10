<?php
session_start();

// destroy all session
session_unset();
session_destroy();

// redirect to login page
header("Location: login.php");
exit;
?>