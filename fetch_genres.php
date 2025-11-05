<?php
require_once 'db.php';

function getGenres() {
    $connection = getDbConnection();
    $result = pg_query($connection, "SELECT * FROM genres");

    $genres = [];
    if ($result) {
        while ($row = pg_fetch_assoc($result)) {
            $genres[] = $row;
        }
    }

    pg_close($connection);

    return $genres;
}
?>
