<?php
// Start session to track login state
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];  // Get the logged-in user's ID
$username = $_SESSION['username'];  // Get the logged-in user's username

// Database connection
require_once 'db.php';
$conn = getDbConnection();

// Handle new review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_review'])) {
    $movie_id = $_POST['movie_id'];
    $review_text = trim($_POST['review_text']);

    if (!empty($review_text)) {
        $insert_query = "INSERT INTO reviews (movie_id, user_id, review_text) VALUES ($1, $2, $3)";
        $insert_result = pg_query_params($conn, $insert_query, array($movie_id, $user_id, $review_text));

        if ($insert_result) {
            $successMessage = "Review added successfully!";
        } else {
            $errorMessage = "Error adding the review.";
        }
    } else {
        $errorMessage = "Review text cannot be empty.";
    }
}

// Fetch user's reviews
$reviews_query = "SELECT r.review_id, r.review_text, r.created_at, m.title 
                  FROM reviews r 
                  JOIN movies m ON r.movie_id = m.movie_id 
                  WHERE r.user_id = $1";
$reviews_result = pg_query_params($conn, $reviews_query, array($user_id));
$reviews = [];

if ($reviews_result && pg_num_rows($reviews_result) > 0) {
    while ($row = pg_fetch_assoc($reviews_result)) {
        $reviews[] = $row;
    }
}

// Fetch movies for the dropdown
$movies_query = "SELECT movie_id, title FROM movies";
$movies_result = pg_query($conn, $movies_query);
$movies = [];

if ($movies_result && pg_num_rows($movies_result) > 0) {
    while ($row = pg_fetch_assoc($movies_result)) {
        $movies[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <h1>Your Reviews</h1>
        <div class="navigation">
            <a href="index.php" class="home-button">Home</a>
            <a href="logout.php" class="logout-button">Logout</a>
        </div>
    </header>

    <!-- Greeting Section -->
    <section class="greeting">
        <h2>Hello, <?php echo htmlspecialchars($username); ?>!</h2>
    </section>

    <!-- Reviews Section -->
    <section class="reviews">
        <!-- Feedback Messages -->
        <?php if (isset($successMessage)): ?>
        <p class="success">
            <h3 style="color: #62A87C;">
                <?php echo htmlspecialchars($successMessage); ?>
             </h3>
        </p>
    <?php endif; ?>
        <?php if (isset($errorMessage)): ?>
            <p class="error"><?php echo $errorMessage; ?></p>
        <?php endif; ?>

        <!-- Display User's Reviews -->
        <h2>Your Reviews</h2>
        <?php if (count($reviews) > 0): ?>
            <ul>
                <?php foreach ($reviews as $review): ?>
                    <li class="review-item" style="margin-bottom: 20px;">
                        <div class="review-title">
                            <h3><strong style="color: white;">Movie:</strong> 
                            <span style="color: #BE6E46; font-weight: bold;">
                                <?php echo htmlspecialchars($review['title']); ?> </h3>
                            </span>
                        </div>
                        <div class="review-details" style="color: white;">
                            <p><?php echo htmlspecialchars($review['review_text']); ?></p>
                            <p><strong>Date:</strong> 
                                <?php echo htmlspecialchars(date('Y-m-d', strtotime($review['created_at']))); ?>
                            </p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p style="color: white;">You have not added any reviews yet.</p>
        <?php endif; ?>

        <!-- Add New Review -->
        <h3>Add New Review</h3>
        <form method="POST" action="reviews.php">
            <label for="movie_id" style="color: white;">Select Movie:</label>
            <select name="movie_id" id="movie_id" required>
                <?php foreach ($movies as $movie): ?>
                    <option value="<?php echo htmlspecialchars($movie['movie_id']); ?>">
                        <?php echo htmlspecialchars($movie['title']); ?>
                    </option>
                <?php endforeach; ?>
            </select><br>
            <textarea name="review_text" placeholder="Write your review here (max 5000 characters)" maxlength="5000" required></textarea><br>
            <button type="submit" name="add_review">Add Review</button>
        </form>
    </section>
</body>
</html>
