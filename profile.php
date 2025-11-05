<?php
// Start session to track login state
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];  // Get the logged-in user's ID
$username = $_SESSION['username'];  // Get the logged-in user's username

// Database connection
require_once 'db.php';
$conn = getDbConnection();

// Fetch the user's watchlist
$query = "SELECT m.movie_id, m.title, m.year_of_apparition, m.duration, m.age_recommendation, m.rating, m.description
          FROM movies m
          JOIN watchlists w ON m.movie_id = w.movie_id
          WHERE w.user_id = $1";  // Using placeholder for security

$result = pg_query_params($conn, $query, array($user_id));

if (!$result) {
    echo "<p>Error executing query for watchlist.</p>";
    exit;
}

$watchlistMovies = [];
if (pg_num_rows($result) > 0) {
    while ($row = pg_fetch_assoc($result)) {
        $watchlistMovies[] = $row;
    }
}

// Handle movie removal
if (isset($_POST['remove_movie_id'])) {
    $movie_id = $_POST['remove_movie_id'];
    $delete_query = "DELETE FROM watchlists WHERE user_id = $1 AND movie_id = $2";
    $delete_result = pg_query_params($conn, $delete_query, array($user_id, $movie_id));

    if ($delete_result) {
        header("Location: profile.php"); // Refresh the page after removal
        exit;
    } else {
        echo "<p>Error removing movie from watchlist.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Watchlist</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <h1>Your Watchlist</h1>
        <div class="navigation">
            <a href="index.php" class="home-button">Home</a>
            <a href="logout.php" class="logout-button">Logout</a>
        </div>
    </header>

    <!-- Greeting Section -->
    <section class="greeting">
        <h2>Hello, <?php echo htmlspecialchars($username); ?>!</h2>
    </section>

    <!-- Watchlist Section -->
    <section class="watchlist">
        <!-- <h2>Your Watchlist</h2> -->
        <?php if (count($watchlistMovies) > 0): ?>
            <ul>
                <?php foreach ($watchlistMovies as $movie): ?>
                    <li class="movie-item">
                        <!-- Movie Title and Remove Button -->
                        <div class="movie-title">
                            <strong style="color: #BE6E46;"><?php echo htmlspecialchars($movie['title']); ?></strong>
                            <form method="POST" action="profile.php" style="display:inline;">
                                <input type="hidden" name="remove_movie_id" value="<?php echo $movie['movie_id']; ?>">
                                <button type="submit" class="remove-button">Remove</button>
                            </form>
                        </div>

                        <!-- Movie Details -->
                        <div class="movie-details" style="color: white;">
                            <p>(<?php echo $movie['year_of_apparition']; ?>, <?php echo $movie['age_recommendation']; ?>)</p>
                            <p>Rating: <?php echo $movie['rating']; ?></p>
                            <p><?php echo $movie['description']; ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p style="color: white;">You have no movies in your watchlist.</p>
        <?php endif; ?>
    </section>
</body>
</html>
