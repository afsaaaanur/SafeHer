
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "help_seeker") {
    header("Location: login.php?role=help_seeker");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Help Seeker Dashboard</title>
    <link rel="stylesheet" href="seeker_dashboard.css">
</head>

<body>

    <div class="navbar">
        <h2>SafeHer</h2>
<a href="../controller/UserController.php?logout=1"
   onclick="return confirmLogout();">
    Logout
</a>
    </div>

    <div class="dashboard-container">

<h1>
    <?php
    if (isset($_COOKIE["safeher_user"])) {
        echo "Welcome back, " . htmlspecialchars($_COOKIE["safeher_user"]) . "!";
    } else {
        echo "Welcome, " . htmlspecialchars($_SESSION["full_name"]) . "!";
    }
    ?>
</h1>
        <p class="intro">We're here to help. Let us know what kind of assistance you need.</p>

        <?php
        if (isset($_GET["success"])) {
            echo "<p class='success'>Your request has been submitted successfully!</p>";
        }

        if (isset($_GET["error"])) {
            echo "<p class='error'>Please describe your situation.</p>";
        }
        ?>

        <div class="request-section">

            <h2>Request Assistance</h2>
            <p>Choose the type of support you need and tell us a little about your situation.</p>

           <form id="helpForm" method="POST" action="../controller/UserController.php">

    <input type="hidden" name="submit_request" value="1">
    <input type="hidden" name="ajax" value="1">

    <label>Type of Assistance</label>

    <select name="request_type" required>
        <option value="">Select Assistance</option>
        <option value="emergency">Emergency Assistance</option>
        <option value="legal">Legal Assistance</option>
    </select>

    <label>Describe Your Situation</label>

    <textarea name="details" rows="4"
    placeholder="Tell us how we can help..." required></textarea>

    <p id="responseMessage"></p>

    <button type="submit">Submit Request</button>

</form>
            <p id="responseMessage"></p>

        </div>

        <div class="requests-link">
            <div>
                <h3>Want to check your previous requests?</h3>
                <p>View your submitted requests, track their progress, and check the latest status updates.</p>
            </div>

            <a href="my_requests.php">View My Requests</a>
        </div>

    </div>
<script src="ajax.js"></script>
</body>
</html>
<script>

function confirmLogout() {

    var answer = confirm("Are you sure you want to logout?");

    if (answer == true) {
        return true;
    } else {
        return false;
    }

}

</script>