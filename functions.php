<?php

// Function to check whether a user is logged in
function check_login($con)
{
    if (isset($_SESSION['user_id'])) {

        // Get the logged-in user's ID
        $id = $_SESSION['user_id'];

        // Search for the user in the database
        $query = "SELECT user_id, user_name, password
                  FROM users
                  WHERE user_id = ?
                  LIMIT 1";

        $stmt = mysqli_prepare($con, $query);

        if ($stmt) {

            // Bind user ID
            mysqli_stmt_bind_param($stmt, "s", $id);

            // Execute query
            mysqli_stmt_execute($stmt);

            // Get result
            $result = mysqli_stmt_get_result($stmt);

            // Check if user exists
            if ($result && mysqli_num_rows($result) > 0) {

                $user_data = mysqli_fetch_assoc($result);

                mysqli_stmt_close($stmt);

                return $user_data;
            }

            mysqli_stmt_close($stmt);
        }
    }

    // If user is not logged in, redirect to login
    header("Location: login.php");
    exit;
}


// Function to generate random user ID
function random_num($length)
{
    $text = "";

    if ($length < 5) {
        $length = 5;
    }

    $len = rand(4, $length);

    for ($i = 0; $i < $len; $i++) {

        $text .= rand(0, 9);

    }

    return $text;
}

?>