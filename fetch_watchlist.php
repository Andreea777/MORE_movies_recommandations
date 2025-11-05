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

// Query to get movies from the watchlist
$query = "SELECT m.title, m.year_of_apparition, m.duration, m.age_recommendation, m.rating, m.description
          FROM movies m
          JOIN watchlists w ON m.movie_id = w.movie_id
          WHERE w.user_id = $1";  // Using placeholder for security

// Execute the query using pg_query_params to bind parameters in PostgreSQL
$result = pg_query_params($conn, $query, array($user_id));

// Check if the query executed successfully
if (!$result) {
    echo json_encode(['error' => 'Error executing query']);
    exit;
}

// Check if the user has movies in the watchlist
if (pg_num_rows($result) > 0) {
    $movies = [];
    while ($row = pg_fetch_assoc($result)) {
        $movies[] = [
            'title' => $row['title'],
            'year_of_apparition' => $row['year_of_apparition'],
            'duration' => $row['duration'],
            'age_recommendation' => $row['age_recommendation'],
            'rating' => $row['rating'],
            'description' => $row['description']
        ];
    }
    echo json_encode($movies);  // Return the watchlist movies in JSON format
} else {
    echo json_encode(['error' => 'No movies in your watchlist']);
}
?>


