<?php
// Include the database connection
require_once 'db.php';

// Check if the necessary data is received
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['user_id'], $data['movie_id'])) {
    $user_id = $data['user_id'];
    $movie_id = $data['movie_id'];

    // Get the database connection
    $conn = getDbConnection();

    // Check if the movie is already in the user's watchlist
    $checkWatchlistSql = "SELECT 1 FROM watchlists WHERE user_id = $1 AND movie_id = $2";
    $checkResult = pg_query_params($conn, $checkWatchlistSql, array($user_id, $movie_id));

    if (pg_num_rows($checkResult) > 0) {
        echo json_encode(['error' => 'Movie already in watchlist']);
    } else {
        // Add the movie to the watchlist
        $insertQuery = "INSERT INTO watchlists (user_id, movie_id) VALUES ($1, $2)";
        $insertResult = pg_query_params($conn, $insertQuery, array($user_id, $movie_id));

        if ($insertResult) {
            echo json_encode(['success' => 'Movie added to watchlist']);
        } else {
            echo json_encode(['error' => 'Error adding movie to watchlist'] );
        }
        
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
