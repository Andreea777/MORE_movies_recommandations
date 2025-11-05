<?php
// Start session
session_start();

// Destroy the session to log the user out
session_unset();  // Clear all session variables
session_destroy();  // Destroy the session

// Redirect to index.php with the 'logout' parameter
header("Location: index.php?logout=true");
exit;
?>
