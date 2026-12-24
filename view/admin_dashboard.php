<?php

session_start();

// Check Admin Login

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {

    header("Location: login.php?role=admin");
    exit();

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard - SafeHer</title>

    <link rel="stylesheet" href="admin_dashboard.css">

</head>

<body>

    <div class="navbar">

        <h2>SafeHer Admin</h2>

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

        <p>Manage SafeHer accounts and assistance requests from here.</p>


        <div class="dashboard-cards">

            <div class="card">

                <h2>Emergency Responders</h2>

                <p>Create and manage Emergency Responder accounts.</p>

                <a href="manage_responders.php">Manage Responders</a>

            </div>


            <div class="card">

                <h2>Legal Advisors</h2>

                <p>Create and manage Legal Advisor accounts.</p>

                <a href="manage_advisors.php">Manage Advisors</a>

            </div>


            <div class="card">

                <h2>Help Seekers</h2>

                <p>View and manage registered Help Seeker accounts.</p>

                <a href="manage_seekers.php">Manage Help Seekers</a>

            </div>


            <div class="card">

                <h2>Assistance Requests</h2>

                <p>View all Emergency and Legal Assistance requests.</p>

                <a href="assistance_requests.php">View Requests</a>

            </div>

        </div>

    </div>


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

</body>

</html>
