<?php
session_start();

require_once __DIR__ . "/connection.php";
require_once __DIR__ . "/functions.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Collect form data
    $user_name = trim($_POST['user_name'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate username
    if (empty($user_name) || empty($password)) {

        $error = "Please fill in all fields.";

    } elseif (is_numeric($user_name)) {

        $error = "Username cannot contain only numbers.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } elseif (!preg_match('/[^A-Za-z0-9\s]/', $password)) {

        $error = "Password must contain at least one special character.";

    } else {

        // Generate user ID
        $user_id = random_num(20);

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert user into database securely
        $query = "INSERT INTO users (user_id, user_name, password)
                  VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($con, $query);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $user_id,
                $user_name,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {

                header("Location: login.php");
                exit;

            } else {

                $error = "Registration failed. Please try again.";

            }

            mysqli_stmt_close($stmt);

        } else {

            $error = "Database query could not be prepared.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign Up</title>

    <link rel="stylesheet" href="login.css">
</head>

<body>

<div id="box">

    <form method="POST">

        <h2>Create Account</h2>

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
            autocomplete="new-password"
            required
        >

        <br><br>

        <input type="submit" value="Sign Up">

        <br><br>

        <a href="login.php">Already have an account? Login</a>

    </form>

</div>
  <script src="login.js" defer></script>
</body>
</html>