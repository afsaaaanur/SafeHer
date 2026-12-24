
<?php

session_start();

// Check whether the user is logged in as a Help Seeker

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "help_seeker") {

    header("Location: login.php?role=help_seeker");
    exit();

}

// Get the assistance type from the dashboard

$request_type = "";

if (isset($_GET["type"])) {
    $request_type = $_GET["type"];
}

if ($request_type != "emergency" && $request_type != "legal") {

    header("Location: seeker_dashboard.php");
    exit();

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Request Assistance - SafeHer</title>

    <link rel="stylesheet" href="ask_help.css">

</head>

<body>

    <div class="container">

        <h1>Request Assistance</h1>

        <p>Tell us how SafeHer can help you.</p>

        <form method="post" action="../controller/UserController.php">

            <input type="hidden" name="submit_request" value="1">

            <label>Type of Assistance</label>

            <select name="request_type" required>

                <option value="emergency"
                <?php if ($request_type == "emergency") echo "selected"; ?>>
                    Emergency Assistance
                </option>

                <option value="legal"
                <?php if ($request_type == "legal") echo "selected"; ?>>
                    Legal Assistance
                </option>

            </select>

            <label>Describe Your Situation</label>

            <textarea name="details" rows="6"
            placeholder="Please explain your situation..." required></textarea>

            <button type="submit">Submit Request</button>

        </form>

        <a href="seeker_dashboard.php">Back to Dashboard</a>

    </div>

</body>

</html>
