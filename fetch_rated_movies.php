<?php
// Start session to track login state
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];  // Get the logged-in user's ID

// Database connection
require_once 'db.php';
$conn = getDbConnection();

// Query to get rated movies
$query = "SELECT m.title, umr.rating
          FROM user_movie_ratings umr
          JOIN movies m ON umr.movie_id = m.movie_id
          WHERE umr.user_id = $1";  // Using placeholder for security

// Execute the query using pg_query_params to bind parameters in PostgreSQL
$result = pg_query_params($conn, $query, array($user_id));

// Check if the query executed successfully
if (!$result) {
    echo json_encode(['error' => 'Error executing query']);
    exit;
}

// Check if the user has rated any movies
if (pg_num_rows($result) > 0) {
    $movies = [];
    while ($row = pg_fetch_assoc($result)) {
        $movies[] = [
            'title' => $row['title'],
            'rating' => $row['rating']
        ];
    }
    echo json_encode($movies);  // Return the rated movies in JSON format
} else {
    echo json_encode(['error' => 'No rated movies found']);
}
?>
