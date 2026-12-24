
<?php

$error = "";
$success = "";

if (isset($_GET["error"])) {

    if ($_GET["error"] == "empty") {
        $error = "Please fill in all fields.";
    }
    else if ($_GET["error"] == "email_format") {
        $error = "Please enter a valid email address.";
    }
    else if ($_GET["error"] == "phone") {
        $error = "Phone number must contain exactly 11 digits.";
    }
    else if ($_GET["error"] == "password_length") {
        $error = "Password must be at least 6 characters.";
    }
    else if ($_GET["error"] == "capital") {
        $error = "Password must contain a capital letter.";
    }
    else if ($_GET["error"] == "small") {
        $error = "Password must contain a small letter.";
    }
    else if ($_GET["error"] == "number") {
        $error = "Password must contain a number.";
    }
    else if ($_GET["error"] == "special") {
        $error = "Password must contain a special character.";
    }
    else if ($_GET["error"] == "confirm") {
        $error = "Passwords do not match.";
    }
    else if ($_GET["error"] == "duplicate") {
        $error = "This email is already registered.";
    }
    else {
        $error = "Registration failed. Please try again.";
    }

}

if (isset($_GET["success"])) {

    $success = "Registration successful! You can now log in.";

}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHer Registration</title>

    <link rel="stylesheet" href="register.css">

</head>

<body>

    <div class="register-container">

        <h2>SafeHer</h2>

        <h3>Create Your Account</h3>

        <p>Register to access SafeHer support services.</p>

        <p id="error" class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>

        <p class="success">
            <?php echo htmlspecialchars($success); ?>
        </p>

        <form method="post"
              action="../controller/UserController.php"
              onsubmit="return validateForm()"
              novalidate>

            <input type="hidden" name="register" value="1">

            <label for="full_name">Full Name:</label>

            <input type="text" id="full_name" name="full_name"
                   placeholder="Enter your full name">

            <label for="email">Email Address:</label>

            <input type="text" id="email" name="email"
                   placeholder="Enter your email">

            <label for="phone">Phone Number:</label>

            <input type="text" id="phone" name="phone"
                   placeholder="Enter your phone number">

            <label for="password">Password:</label>

            <input type="password" id="password" name="password"
                   placeholder="Create a password">

            <label for="confirm_password">Confirm Password:</label>

            <input type="password" id="confirm_password" name="confirm_password"
                   placeholder="Confirm your password">

            <button type="submit">Register</button>

        </form>

        <p>Already have an account?</p>

        <a href="login.php?role=help_seeker">Login Here</a>

        <br><br>

        <a href="index.php">Back to Home</a>

    </div>

    <script src="register.js"></script>

</body>

</html>
