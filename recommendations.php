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

// Fetch recommendations for the user
$query = "
    SELECT m.movie_id, m.title, m.year_of_apparition, m.duration, m.age_recommendation, m.rating, m.description,
           array_agg(g.name) AS genres, MAX(r.recommended_at) AS recommended_at
    FROM movies m
    JOIN recommendations r ON m.movie_id = r.movie_id
    LEFT JOIN movie_genre mg ON m.movie_id = mg.movie_id
    LEFT JOIN genres g ON mg.genre_id = g.genre_id
    WHERE r.user_id = $1
    GROUP BY m.movie_id
    ORDER BY recommended_at DESC";  // Fetch recommendations sorted by the most recent

$result = pg_query_params($conn, $query, array($user_id));

if (!$result) {
    echo "<p>Error fetching recommendations.</p>";
    exit;
}

$recommendedMovies = [];
if (pg_num_rows($result) > 0) {
    while ($row = pg_fetch_assoc($result)) {
        $recommendedMovies[] = $row;
    }
}

// Handle "Get a random MoRe!" button
if (isset($_POST['get_random_more'])) {
    // Query to find a random movie that meets all conditions except age
    $random_query = "
    SELECT m.movie_id, m.title, m.year_of_apparition, m.duration, m.age_recommendation, m.rating, m.description,
           array_agg(g.name) AS genres
    FROM movies m
    LEFT JOIN movie_genre mg ON m.movie_id = mg.movie_id
    LEFT JOIN genres g ON mg.genre_id = g.genre_id
    WHERE m.movie_id NOT IN (
            SELECT movie_id FROM recommendations WHERE user_id = $1
            UNION
            SELECT movie_id FROM reviews WHERE user_id = $1
            UNION
            SELECT movie_id FROM watchlists WHERE user_id = $1
        )
    GROUP BY m.movie_id
    ORDER BY RANDOM()
    LIMIT 1";  // Randomly select one movie that the user is eligible to watch

    // Execute the random movie query
    $random_result = pg_query_params($conn, $random_query, array($user_id));

    if ($random_result && pg_num_rows($random_result) > 0) {
        $randomMovie = pg_fetch_assoc($random_result);

        // Insert the random movie into the recommendations table
        $insert_query = "
            INSERT INTO recommendations (user_id, movie_id)
            VALUES ($1, $2)";
        $insert_result = pg_query_params($conn, $insert_query, array($user_id, $randomMovie['movie_id']));

        if ($insert_result) {
            // Redirect to refresh the page and show the new recommendation
            header("Location: recommendations.php");
            exit;
        } else {
            echo "<p>Error adding random recommendation.</p>";
        }
    } else {
        echo "<p style='color: white;'>No available movies for new recommendations that meet your criteria.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Recommendations</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <h1>Movies for you</h1>
        <h2>- MoRe's Recommendations -</h2>
        <div class="navigation">
            <a href="index.php" class="home-button">Home</a>
            <a href="logout.php" class="logout-button">Logout</a>
        </div>
    </header>

    <!-- Greeting Section -->
    <section class="greeting">
        <h2>Hello, <?php echo htmlspecialchars($username); ?>!</h2>
    </section>

    <!-- Recommendations Section -->
    <section class="recommendations">
    <?php if (count($recommendedMovies) > 0): ?>
        <ul>
            <?php foreach ($recommendedMovies as $movie): ?>
                <li class="movie-item">
                    <!-- Movie Title -->
                    <div class="movie-title">
                        <h3>
                            <a href="movie_details.php?id=<?php echo $movie['movie_id']; ?>">
                                <?php echo htmlspecialchars($movie['title']); ?>
                            </a>
                        </h3>
                    </div>

                    <!-- Movie Details -->
                    <div class="movie-details" style="color: white;">
                        <p>(<?php echo htmlspecialchars($movie['year_of_apparition']); ?>, <?php echo htmlspecialchars($movie['age_recommendation']); ?>)</p>
                        <p>Duration: <?php echo htmlspecialchars($movie['duration']); ?> mins</p>
                        <p>Rating: <?php echo htmlspecialchars($movie['rating']); ?></p>
                        <p><?php echo htmlspecialchars($movie['description']); ?></p>

                        <!-- Movie Genres -->
                        <p><strong>Genres:</strong> 
                            <?php echo is_array($movie['genres']) ? htmlspecialchars(implode(', ', $movie['genres'])) : htmlspecialchars($movie['genres']); ?>
                        </p>

                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p style="color: white;">You have no movie recommendations at the moment.</p>
    <?php endif; ?>
</section>


    <!-- Get a Random Recommendation Button -->
    <section class="random-more">
        <form method="POST" action="recommendations.php">
            <button type="submit" name="get_random_more" class="random-button" style="background-color: #BE6E46; color: white; padding: 10px 20px; border: none; cursor: pointer;">
                Get a Random MoRe!
            </button>
        </form>
    </section>
</body>
</html>
