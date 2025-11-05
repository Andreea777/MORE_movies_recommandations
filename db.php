<?php
// db.php
function getDbConnection() {
    $connection = pg_connect("host=localhost dbname=movierecs user=postgres password=andreea1");

    if (!$connection) {
        die("Error connecting to the database.");
    }

    return $connection;
}
?>
