<?php
session_start();
session_unset();
session_destroy();
header("Location: translator.php"); // redirect to your main page
exit();
?>
