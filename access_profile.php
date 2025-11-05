<?php
// access_profile.php
session_start(); // Ensure session is started

require_once 'fetch_user_info.php';

// Get the logged-in user's username (you might have it in the session)
$username = $_SESSION['username'] ?? ''; // Make sure the username is available from session

// Check if the username is set
if (!$username) {
    echo "Username not found in session!";
    exit;
}

// Fetch user information
$userInfo = getUserInfo($username);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="profile-container">
        <h1>User Profile</h1>

        <?php if ($userInfo): ?>
            <p class="white-text"><h3><strong>Username:</strong> <?php echo htmlspecialchars($userInfo['username']); ?></p></h3>
            <p class="white-text"><strong>Age:</strong> <?php echo htmlspecialchars($userInfo['age']); ?></p>
            <p class="white-text"><strong>Email:</strong> <?php echo htmlspecialchars($userInfo['email']); ?></p>
            <p class="white-text"><strong>Account Created On:</strong> <?php echo htmlspecialchars($userInfo['created_at']); ?></p>
            
            <?php if ($userInfo['profile_picture']): ?>
                <div>
                    <h3>Profile Picture:</h3>
                    <img src="display_profile_picture.php?username=<?php echo urlencode($username); ?>" alt="Profile Picture" style="width: 150px; height: 150px; border-radius: 50%;">
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p class="white-text">User information not found.</p>
        <?php endif; ?>
    </div>

</body>
</html>
