<?php
// Start session to track login state
session_start();

// Include modular components
require_once 'includes/header.php';

// Check if the user requested a logout
if (isset($_GET['logout'])) {
    session_destroy(); // Destroy the session
    header("Location: index.php"); // Redirect to login page
    exit;
}

// Check login state
$isLoggedIn = isset($_SESSION['username']);
$username = $isLoggedIn ? $_SESSION['username'] : '';

// Handle login request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    require_once 'login.php';
}
?>

<!-- Main Section -->
<?php if (!$isLoggedIn): ?>
    <!-- Login Form -->
    <h2>Please log in to access the movie recommendations</h2>
    <?php if (isset($loginError)) echo "<p class='error'>$loginError</p>"; ?>
    <form method="POST" action="index.php">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
<?php else: ?>
    <!-- Welcome Section -->
    <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>

    <!-- New MoRe container -->
    <div class="more-container">
        <h3><strong>MoRe gives you the best Movie Recommendations!</strong></h3>
        <p><strong>MoRe helps you choose movies faster based on ratings, genres, and past reviews, making it easy for you to find your next movie to watch!</strong></p>
        <br><br>
    </div>

    <!-- Logout Section -->
    <div class="logout-container">
    <a href="access_profile.php" class="profile-button" style="background-color: #BE6E46; color: white;">Profile</a>
    <br><br>
        <form method="GET" action="index.php">
            <input type="hidden" name="logout" value="true">
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>

    <!-- Profile Button Section (to the left of the logout button) -->
    <div class="profile-container">
        <a href="profile.php" class="profile-button" style="background-color: #BE6E46; color: white;">Manage Watchlist</a>
        <a href="reviews.php" class="profile-button" style="background-color: #BE6E46; color: white;">Manage Reviews</a>
    </div>

    <!-- 'Get a MoRe!' button -->
    <div class="recommendations-container">
        <br><br>
        <a href="recommendations.php" class="profile-button" style="background-color: #BE6E46; color: white;">Get a MoRe!</a>
    </div>

    <!-- Button to toggle movies -->
    <br><br><br>
    <button id="toggleMoviesButton" onclick="toggleMovies()">Show All Movies</button>
    <div id="movie-list" class="movie-list"></div>

    <!-- Watchlist Section -->
    <h2>Your Watchlist</h2>
    <button id="toggleWatchlistButton" onclick="toggleWatchlist()">Show My Watchlist</button>
    <div id="watchlist" class="movie-list"></div>

    <!-- Genre Section -->
    <h2>Pick a Genre</h2>
    <div id="genre-list">
        <?php
        // Fetch genres from the database
        require_once 'fetch_genres.php';
        $genres = getGenres();
        foreach ($genres as $genre) {
            echo "<button class='genre-button' data-genre='" . htmlspecialchars($genre['name']) . "'>" . htmlspecialchars($genre['name']) . "</button>";
        }
        ?>
    </div>

    <!-- Movie List by Genre Section -->
    <div id="genre-movie-list" class="movie-list"></div>

    <!-- Top 5 Best Rated Movies Section -->
    <h2>Top 5 Best Rated Movies of All Times</h2>
    <button id="topMoviesButton" onclick="fetchTopRatedMovies()">Show Top 5 Rated Movies</button>
    <div id="top-movies-list" class="movie-list"></div>

    <!-- Rated Movies Section -->
    <h2>Your Rated Movies</h2>
    <button id="toggleRatedMoviesButton" onclick="toggleRatedMovies()">Show My Rated Movies</button>
    <div id="rated-movie-list" class="movie-list"></div>

<?php endif; ?>

<!-- Script Section -->
<script>
    let moviesVisible = false;
    let watchlistVisible = false;
    let ratedMoviesVisible = false;
    let allMoviesData = []; // Store all movie data for search functionality

    function toggleMovies() {
        const movieListDiv = document.getElementById("movie-list");
        const toggleMoviesButton = document.getElementById("toggleMoviesButton");

        if (!moviesVisible) {
            fetch('fetch_movies.php?action=fetch')
                .then(response => response.json())
                .then(data => {
                    const movieListHTML = data.map(movie => `
                        <li><a href="movie_details.php?id=${movie.movie_id}">${movie.title}</a></li>
                    `).join('');
                    movieListDiv.innerHTML = `<ul>${movieListHTML}</ul>`;
                    toggleMoviesButton.textContent = "Hide All Movies";
                });
        } else {
            movieListDiv.innerHTML = '';
            toggleMoviesButton.textContent = "Show All Movies";
        }
        moviesVisible = !moviesVisible;
    }

    // Fetch and toggle watchlist
    function toggleWatchlist() {
        const watchlistDiv = document.getElementById("watchlist");
        const toggleWatchlistButton = document.getElementById("toggleWatchlistButton");

        if (!watchlistVisible) {
            fetch('fetch_watchlist.php?action=fetch_watchlist')
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        watchlistDiv.innerHTML = `<p class="error">${data.error}</p>`;
                    } else {
                        const watchlistHTML = data.map(movie => `
                            <li>
                                <strong>${movie.title}</strong> (${movie.year_of_apparition}, ${movie.age_recommendation})
                                <br>Rating: ${movie.rating}<br>${movie.description}
                            </li>`).join('');
                        watchlistDiv.innerHTML = `<ul>${watchlistHTML}</ul>`;
                    }
                    toggleWatchlistButton.textContent = "Hide My Watchlist";
                });
        } else {
            watchlistDiv.innerHTML = '';
            toggleWatchlistButton.textContent = "Show My Watchlist";
        }
        watchlistVisible = !watchlistVisible;
    }

    // Fetch the top 5 best-rated movies of all time with toggle functionality
function fetchTopRatedMovies() {
    const topMoviesListDiv = document.getElementById("top-movies-list");
    const topMoviesButton = document.getElementById("topMoviesButton");

    // If the movie list is already visible, hide it
    if (topMoviesListDiv.style.display === "block") {
        topMoviesListDiv.style.display = "none";
        topMoviesButton.textContent = "Show Top 5 Rated Movies"; // Change button text
        return;
    }

    // Otherwise, show the movie list and fetch data
    fetch('fetch_top_movies.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                topMoviesListDiv.innerHTML = `<p class="error">${data.error}</p>`;
            } else {
                const movieListHTML = data.map(movie => `
                    <li>
                        <strong>${movie.title}</strong> - Rating: ${movie.rating}
                    </li>`).join('');
                topMoviesListDiv.innerHTML = `<ul>${movieListHTML}</ul>`;
            }
            topMoviesListDiv.style.display = "block"; // Show the list
            topMoviesButton.textContent = "Hide Top 5 Rated Movies"; // Change button text
        });
}


    // Fetch and toggle rated movies
    function toggleRatedMovies() {
        const ratedMovieListDiv = document.getElementById("rated-movie-list");
        const toggleRatedMoviesButton = document.getElementById("toggleRatedMoviesButton");

        if (!ratedMoviesVisible) {
            fetch('fetch_rated_movies.php')
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        ratedMovieListDiv.innerHTML = `<p class="error">${data.error}</p>`;
                    } else {
                        const ratedMovieListHTML = data.map(movie => `
                            <li>
                                <strong>${movie.title}</strong> - Rating: ${movie.rating}
                            </li>`).join('');
                        ratedMovieListDiv.innerHTML = `<ul>${ratedMovieListHTML}</ul>`;
                    }
                    toggleRatedMoviesButton.textContent = "Hide My Rated Movies";
                });
        } else {
            ratedMovieListDiv.innerHTML = '';
            toggleRatedMoviesButton.textContent = "Show My Rated Movies";
        }
        ratedMoviesVisible = !ratedMoviesVisible;
    }

    // Fetch and toggle movies by genre
    let genresVisible = {};

    function toggleMoviesByGenre(genre) {
        const genreMovieListDiv = document.getElementById("genre-movie-list");

        if (!genresVisible[genre]) {
            fetch('fetch_movies_by_genre.php?genre=' + encodeURIComponent(genre))
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        genreMovieListDiv.innerHTML = `<p class="error">${data.error}</p>`;
                    } else {
                        const movieListHTML = data.map(movie => `
                            <li>
                                <strong>${movie.title}</strong> (${movie.year_of_apparition})
                                <br>Duration: ${movie.duration} mins | Rating: ${movie.rating}
                            </li>`).join('');
                        genreMovieListDiv.innerHTML = `<ul>${movieListHTML}</ul>`;
                    }
                });
        } else {
            genreMovieListDiv.innerHTML = ''; // Clear movie list if genre is clicked again
        }

        genresVisible[genre] = !genresVisible[genre];
    }

    // Add event listeners to genre buttons
    const genreButtons = document.querySelectorAll('.genre-button');
    genreButtons.forEach(button => {
        button.addEventListener('click', function() {
            toggleMoviesByGenre(this.getAttribute('data-genre'));
            this.classList.toggle('active');
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>
