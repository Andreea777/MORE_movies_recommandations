<?php
// display_profile_picture.php
require_once 'db.php'; // Include the correct database connection file

// Get the username from the query string
$username = $_GET['username'] ?? '';

// Check if username is provided
if (!$username) {
    die("Username not specified.");
}

// Get the database connection
$connection = getDbConnection();

// Sanitize the username to prevent SQL injection
$username = pg_escape_string($connection, $username);

// SQL query to fetch the profile picture
$sql = "SELECT profile_picture FROM users WHERE username = '$username' LIMIT 1";
$result = pg_query($connection, $sql);

// Check if the query was successful
if ($result && pg_num_rows($result) > 0) {
    $row = pg_fetch_assoc($result);
    $profilePicture = $row['profile_picture'];
    
    // Set the appropriate content type for the image
    header("Content-Type: image/jpeg");
    echo pg_unescape_bytea($profilePicture); // Output the binary data as an image
} else {
    echo "Profile picture not found.";
}

// Close the database connection
pg_close($connection);
?>
