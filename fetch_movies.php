<?php
// fetch_movies.php
require_once 'db.php';

function getMovies() {
    $connection = getDbConnection();
    $result = pg_query($connection, "SELECT movie_id, title FROM movies");

    $movies = [];
    if ($result) {
        while ($row = pg_fetch_assoc($result)) {
            $movies[] = $row; // Including both 'movie_id' and 'title'
        }
    }

    pg_close($connection);

    return $movies;
}

if (isset($_GET['action']) && $_GET['action'] === 'fetch') {
    echo json_encode(getMovies());
    exit;
}
?>
