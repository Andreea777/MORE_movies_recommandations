<?php
// login.php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $usernameInput = $_POST['username'];
    $passwordInput = $_POST['password'];

    $connection = getDbConnection();

    // Query to fetch user_id based on the username and password (no hashing)
    $result = pg_query_params($connection, "SELECT user_id, password FROM users WHERE username = $1", [$usernameInput]);

    if ($result && pg_num_rows($result) > 0) {
        $user = pg_fetch_assoc($result);

        // Check if the password matches directly (as you did before, assuming plaintext passwords)
        if ($user['password'] === $passwordInput) {
            // Set session variables
            $_SESSION['username'] = $usernameInput;
            $_SESSION['user_id'] = $user['user_id'];  // Store the user_id in the session

            // Redirect to the homepage or another page
            header("Location: index.php");
            exit;
        } else {
            // Invalid password
            $loginError = "Invalid username or password.";
        }
    } else {
        // Invalid username
        $loginError = "Invalid username or password.";
    }

    pg_close($connection);
}
?>
