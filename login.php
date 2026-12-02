<?php

session_start();

require_once __DIR__ . "/connection.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Collect form data
    $user_name = trim($_POST['user_name'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate input
    if (empty($user_name) || empty($password)) {

        $error = "Please enter your username and password.";

    } elseif (is_numeric($user_name)) {

        $error = "Please enter a valid username.";

    } else {

        // Search for the username in the database
        $query = "SELECT user_id, user_name, password 
                  FROM users 
                  WHERE user_name = ? 
                  LIMIT 1";

        $stmt = mysqli_prepare($con, $query);

        if ($stmt) {

            // Bind username to prepared statement
            mysqli_stmt_bind_param($stmt, "s", $user_name);

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            // Check if user exists
            if ($result && mysqli_num_rows($result) > 0) {

                $user_data = mysqli_fetch_assoc($result);

                // Verify hashed password
                if (password_verify($password, $user_data['password'])) {

                    // Regenerate session ID for security
                    session_regenerate_id(true);

                    // Store user ID in session
                    $_SESSION['user_id'] = $user_data['user_id'];

                    // Redirect to dashboard
                    header("Location: index.php");
                    exit;

                } else {

                    $error = "Incorrect username or password.";

                }

            } else {

                $error = "Incorrect username or password.";

            }

            mysqli_stmt_close($stmt);

        } else {

            $error = "Something went wrong. Please try again.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link rel="stylesheet" href="login.css">

</head>

<body>

<div id="box">

    <form method="POST">

        <h2>Login</h2>

        <?php if (!empty($error)): ?>

            <p style="color:red;">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php endif; ?>

        <input
            type="text"
            name="user_name"
            placeholder="Enter Username"
            autocomplete="username"
            required
        >

        <br><br>

        <input
            type="password"
            name="password"
            placeholder="Enter Password"
            autocomplete="current-password"
            required
        >

        <br><br>

        <input type="submit" value="Login">

        <br><br>

        <a href="signup.php">Don't have an account? Sign Up</a>

    </form>

</div>
         <script src="login.js" defer></script>
</body>

</html>