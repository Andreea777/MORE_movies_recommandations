<?php
// Include database connection
require_once 'db.php';

// Function to fetch the top 5 rated movies
function getTopRatedMovies() {
    $connection = getDbConnection();
    $query = "SELECT movie_id, title, rating
              FROM movies
              ORDER BY rating DESC
              LIMIT 5";

    $result = pg_query($connection, $query);

    $topMovies = [];
    if ($result) {
        while ($row = pg_fetch_assoc($result)) {
            $topMovies[] = $row; // Including 'movie_id', 'title', and 'rating'
        }
    }

    pg_close($connection);

    return $topMovies;
}

// If the action is to fetch the top rated movies
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $topRatedMovies = getTopRatedMovies();
    echo json_encode($topRatedMovies);
    exit;
}
?>
