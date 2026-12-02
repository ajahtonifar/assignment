<?php

session_start();

require_once __DIR__ . "/connection.php";
require_once __DIR__ . "/functions.php";

// Check whether the user is logged in
$user_data = check_login($con);

// If login is unsuccessful, redirect to login.php
if (!$user_data) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Dashboard</title>

    <link rel="stylesheet" href="login.css">

</head>

<body>

    <div id="box">

        <h1>Welcome to My Website</h1>

        <h2>
            Hello, <?php echo htmlspecialchars($user_data['user_name']); ?>!
        </h2>

        <p>You have successfully logged into your account.</p>

        <br>

        <a href="logout.php">Logout</a>

    </div>
            <script src="login.js" defer></script>
</body>

</html>