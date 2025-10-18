<?php
session_start();

// Destroy the session
session_unset();
session_destroy();

// Redirect to login page with optional message
header("Location: index.php?logout=success");
exit();
?>