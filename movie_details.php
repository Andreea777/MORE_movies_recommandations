<?php
// Start session to track login state
session_start();

// Database connection
require_once 'db.php';

// Get the movie ID from the URL
$movie_id = isset($_GET['id']) ? $_GET['id'] : null;

// Check if movie_id is a valid integer
if ($movie_id && is_numeric($movie_id)) {
    // Get the database connection
    $conn = getDbConnection();

    // SQL query to fetch movie details with multiple directors and producers
    $sql = "SELECT 
    m.title, 
    m.release_date, 
    m.duration, 
    m.age_recommendation, 
    m.rating,
    g.name AS genre, 
    s.name AS studio_name, 
    s.country_of_origin, 
    mpr.provider_name, 
    mpr.link,
    array_agg(DISTINCT p.name) AS producer_names, 
    array_agg(DISTINCT p.biography) AS producer_bios, 
    array_agg(DISTINCT d.name) AS director_names, 
    array_agg(DISTINCT d.biography) AS director_bios, 
    m.movie_poster,
    array_agg(a.name) AS actor_names, 
    array_agg(ma.role) AS actor_roles, 
    array_agg(a.birthdate) AS actor_birthdates
FROM 
    movies m
JOIN 
    movie_producer mp ON m.movie_id = mp.movie_id
JOIN 
    producers p ON mp.producer_id = p.producer_id
JOIN 
    movie_director md ON m.movie_id = md.movie_id
JOIN 
    directors d ON md.director_id = d.director_id
JOIN 
    movie_actor ma ON m.movie_id = ma.movie_id
JOIN 
    actors a ON ma.actor_id = a.actor_id
JOIN 
    movie_genre mg ON m.movie_id = mg.movie_id
JOIN 
    genres g ON mg.genre_id = g.genre_id
JOIN 
    studio s ON m.studio_id = s.studio_id
JOIN 
    movie_providers mpr ON m.movie_id = mpr.movie_id
WHERE 
    m.movie_id = $1
GROUP BY 
    m.movie_id, 
    m.title, 
    g.name, 
    s.name, 
    s.country_of_origin, 
    mpr.provider_name, 
    mpr.link, 
    m.movie_poster, 
    m.release_date, 
    m.duration, 
    m.age_recommendation, 
    m.rating";

    // Prepare and execute the query
    $result = pg_prepare($conn, "movie_details_query", $sql);
    $result = pg_execute($conn, "movie_details_query", array($movie_id));

    // Check for errors in the query
    if (!$result) {
        die("Error fetching movie details.");
    }

    // Fetch the movie details
    $movieDetails = pg_fetch_assoc($result);

    // Get user details if logged in
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    if ($user_id) {
        // Fetch user age
        $userAgeSql = "SELECT age FROM users WHERE user_id = $1";
        $userAgeResult = pg_query_params($conn, $userAgeSql, array($user_id));
        $userAge = pg_fetch_result($userAgeResult, 0, 'age');

        // Extract numeric value from age recommendation (e.g., '13+' becomes 13)
        $ageRecommendation = (int) filter_var($movieDetails['age_recommendation'], FILTER_SANITIZE_NUMBER_INT);

        // Check if the movie is already in the user's watchlist
        $checkWatchlistSql = "SELECT 1 FROM watchlists WHERE user_id = $1 AND movie_id = $2";
        $checkResult = pg_query_params($conn, $checkWatchlistSql, array($user_id, $movie_id));

        $isInWatchlist = pg_num_rows($checkResult) > 0;
    }
} else {
    die("Invalid or missing movie ID.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Details</title>
    <style>
        body {
            background-color: #011627;
            font-family: 'Roboto', sans-serif;
            color: #F6F7F8;
            text-align: center;
            padding: 30px;
        }

        h1 {
            font-size: 60px;
            color: #BE6E46;
            margin-top: 40px;
        }

        .movie-poster {
            margin: 20px auto;
            border: 5px solid #62A87C;
            border-radius: 10px;
            max-width: 400px;
            height: auto;
        }

        h2 {
            font-size: 28px;
            color: #62A87C;
            margin-top: 20px;
        }

        p {
            font-size: 18px;
            margin: 15px 0;
        }

        strong {
            color: #BE6E46;
        }

        a {
            color: #62A87C;
            text-decoration: none;
        }

        a:hover {
            color: #F6F7F8;
            text-decoration: underline;
        }

        .movie-details {
            background-color: #1B2A41;
            padding: 30px;
            border-radius: 10px;
            margin: 0 auto;
            max-width: 800px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        button {
            background-color: #62A87C;
            color: #F6F7F8;
            font-size: 20px;
            padding: 15px 30px;
            border: none;
            cursor: pointer;
            margin-top: 30px;
        }

        button:hover {
            background-color: #004d40;
        }
    </style>
</head>
<body>

<?php if ($movieDetails): ?>
    <div class="movie-details">
        <h1><?php echo htmlspecialchars($movieDetails['title']); ?></h1>

        <?php if ($movieDetails['movie_poster']): ?>
            <?php
            $tempImagePath = sys_get_temp_dir() . '/movie_poster_' . $movie_id . '.jpg';
            file_put_contents($tempImagePath, pg_unescape_bytea($movieDetails['movie_poster']));
            ?>
            <img class="movie-poster" src="data:image/jpeg;base64,<?php echo base64_encode(file_get_contents($tempImagePath)); ?>" alt="Movie Poster">
        <?php endif; ?>

        <p><strong>Release Date:</strong> <?php echo $movieDetails['release_date']; ?></p>
        <p><strong>Duration:</strong> <?php echo $movieDetails['duration']; ?> minutes</p>
        <p><strong>Age Recommendation:</strong> <?php echo $movieDetails['age_recommendation']; ?></p>
        <p><strong>Rating:</strong> <?php echo $movieDetails['rating']; ?></p>

        <h2>Genre:</h2>
        <p><?php echo $movieDetails['genre']; ?></p>

        <h2>Studio:</h2>
        <p><strong>Name:</strong> <?php echo $movieDetails['studio_name']; ?>, <strong>Country:</strong> <?php echo $movieDetails['country_of_origin']; ?></p>

        <h2>Streaming Platforms:</h2>
        <p><strong><?php echo $movieDetails['provider_name']; ?>:</strong> <a href="<?php echo $movieDetails['link']; ?>" target="_blank">Watch here</a></p>

        <h2>Producers:</h2>
        <?php
        $producerNames = explode(',', trim($movieDetails['producer_names'], '{}'));
        $producerBios = explode(',', trim($movieDetails['producer_bios'], '{}'));

        // Use the smaller array size to avoid undefined indexes
        $producerCount = min(count($producerNames), count($producerBios));

        for ($index = 0; $index < $producerCount; $index++) {
            echo "<p><strong>" . htmlspecialchars($producerNames[$index]) . ":</strong> " . htmlspecialchars($producerBios[$index]) . "</p>";
        }
        ?>

        <h2>Directors:</h2>
        <?php
        $directorNames = explode(',', trim($movieDetails['director_names'], '{}'));
        $directorBios = explode(',', trim($movieDetails['director_bios'], '{}'));

        $directorCount = min(count($directorNames), count($directorBios));

        for ($index = 0; $index < $directorCount; $index++) {
            echo "<p><strong>" . htmlspecialchars($directorNames[$index]) . ":</strong> " . htmlspecialchars($directorBios[$index]) . "</p>";
        }
        ?>

        <h2>Actors:</h2>
        <?php
        $actorNames = explode(',', trim($movieDetails['actor_names'], '{}'));
        $actorRoles = explode(',', trim($movieDetails['actor_roles'], '{}'));
        $actorBirthdates = explode(',', trim($movieDetails['actor_birthdates'], '{}'));

        $actorCount = min(count($actorNames), count($actorRoles), count($actorBirthdates));

        for ($index = 0; $index < $actorCount; $index++) {
            echo "<p><strong>" . htmlspecialchars($actorNames[$index]) . "</strong> (Role: " . htmlspecialchars($actorRoles[$index]) . ", Birthdate: " . htmlspecialchars($actorBirthdates[$index]) . ")</p>";
        }
        ?>

        <div id="message"></div>

        <script>
            function addToWatchlist() {
                const movieId = <?php echo $movie_id; ?>;
                const userId = <?php echo $user_id ? $user_id : 'null'; ?>;

                if (userId !== null) {
                    // Make AJAX request to add movie to watchlist
                    fetch('add_to_watchlist.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            user_id: userId,
                            movie_id: movieId
                        }),
                    })
                    .then(response => response.json())
                    .then(data => {
                        const messageDiv = document.getElementById("message");
                        if (data.success) {
                            messageDiv.innerHTML = `<p class="success-message">${data.success}</p>`;
                            // Disable button after adding to watchlist
                            document.getElementById("add-to-watchlist-btn").disabled = true;
                        } else {
                            messageDiv.innerHTML = `<p class="error-message">${data.error}</p>`;
                        }
                    });
                } else {
                    alert("You must be logged in to add movies to your watchlist.");
                }
            }
        </script>

        <?php if ($user_id): ?>
            <?php if ($isInWatchlist): ?>
                <p class="success-message"><h2>This movie is already in your Watchlist! Go see it now!</h2></p>
            <?php elseif ($userAge >= $ageRecommendation): ?>
                <button id="add-to-watchlist-btn" onclick="addToWatchlist()">Add to Watchlist</button>
            <?php else: ?>
                <p class="error-message"><h2>You're not old enough! Check other movies!</h2></p>
            <?php endif; ?>
        <?php else: ?>
            <p class="error-message"><h2>You must be logged in to add movies to your watchlist.</h2></p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <h2>Movie details not found.</h2>
<?php endif; ?>

</body>
</html>
