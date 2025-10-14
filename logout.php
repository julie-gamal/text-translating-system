<?php
session_start();
session_unset();   // Clear session
session_destroy(); // Destroy session
header("Location: translator.php"); // Go back to main page
exit();
?>
