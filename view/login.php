
<?php

$role = "";

if (isset($_GET["role"])) {
    $role = $_GET["role"];
}

if (isset($_POST["role"])) {
    $role = $_POST["role"];
}

// Check which role is logging in

if ($role != "admin" && $role != "responder" &&
    $role != "legal_advisor" && $role != "help_seeker") {

    header("Location: index.php");
    exit();
}

// Set the role name

if ($role == "admin") {
    $role_name = "Admin";
}
else if ($role == "responder") {
    $role_name = "Emergency Responder";
}
else if ($role == "legal_advisor") {
    $role_name = "Legal Advisor";
}
else {
    $role_name = "Help Seeker";
}

// Display error message if login fails

$error = "";

if (isset($_GET["error"])) {
    $error = "Invalid email or password.";
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>SafeHer Login</title>

    <link rel="stylesheet" href="login.css">

</head>

<body>

    <div class="login-container">

        <h2>SafeHer</h2>

        <h3><?php echo $role_name; ?> Login</h3>

        <p>Welcome back! Please log in to continue.</p>

        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>

        <form method="post" action="../controller/UserController.php">

            <input type="hidden" name="login" value="1">

            <input type="hidden" name="role"
                   value="<?php echo htmlspecialchars($role); ?>">

            <label>Email Address</label>

            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <label>Password</label>

            <input type="password" name="password"
                   placeholder="Enter your password" required>

            <button type="submit">Login</button>

        </form>

        <?php

        if ($role == "help_seeker") {

        ?>

            <p>Don't have an account?</p>

            <a href="register.php">Register Now</a>

        <?php

        }

        ?>

        <br><br>

        <a href="index.php">Back to Home</a>

    </div>

</body>

</html>
