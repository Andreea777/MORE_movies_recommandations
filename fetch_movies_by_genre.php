<?php
require_once 'db.php';

if (isset($_GET['genre'])) {
    $genre = $_GET['genre'];

    // Prepare the SQL query to get movies by genre
    $query = "SELECT m.title, m.year_of_apparition, m.duration, m.age_recommendation, m.rating
              FROM movies m
              JOIN movie_genre mg ON m.movie_id = mg.movie_id
              JOIN genres g ON mg.genre_id = g.genre_id
              WHERE g.name = $1";

    $connection = getDbConnection();
    $result = pg_query_params($connection, $query, [$genre]);

    $movies = [];
    if ($result) {
        while ($row = pg_fetch_assoc($result)) {
            $movies[] = $row;
        }
    }

    pg_close($connection);

    echo json_encode($movies);
    exit;
}
?>
