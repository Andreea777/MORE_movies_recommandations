<?php
// fetch_user_info.php
require_once 'db.php'; // Include the correct database connection file

function getUserInfo($username) {
    // Get the database connection using the function from db.php
    $connection = getDbConnection();
    
    // Sanitize the input username to prevent SQL injection
    $username = pg_escape_string($connection, $username);
    
    // SQL query to fetch user info along with profile_picture
    $sql = "SELECT username, email, created_at, age, profile_picture FROM users WHERE username = '$username' LIMIT 1";
    
    // Debug: Output the SQL query for inspection
    error_log("SQL Query: $sql");

    // Execute the query using pg_query
    $result = pg_query($connection, $sql);
    
    // Check if query was successful and fetch the result
    if ($result) {
        $user = pg_fetch_assoc($result);
        
        // Debug: Log the result of the query
        if ($user) {
            error_log("User found: " . print_r($user, true));
        } else {
            error_log("No user found.");
        }

        return $user;
    } else {
        error_log("Error executing query: " . pg_last_error($connection));
        return null; // Return null if the query fails
    }
}
?>
