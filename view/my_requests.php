
<?php

session_start();

// Check Help Seeker login

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "help_seeker") {

    header("Location: login.php?role=help_seeker");
    exit();

}

// Database connection

include "../model/database.php";

// Get logged-in user's ID

$user_id = $_SESSION["user_id"];

// Get user's requests

$sql = "SELECT * FROM requests
        WHERE user_id = ?
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>

    <title>My Requests - SafeHer</title>

    <link rel="stylesheet" href="my_requests.css">

</head>

<body>

    <div class="navbar">

        <h2>SafeHer</h2>

        <a href="seeker_dashboard.php">Back to Dashboard</a>

    </div>


    <div class="container">

        <h1>My Requests</h1>

        <p class="intro">
            Keep track of your assistance requests and stay updated on their progress.
        </p>


        <?php

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

        ?>

                <div class="request-card">

                    <h3>
                        <?php echo htmlspecialchars(ucfirst($row["request_type"])); ?>
                        Assistance
                    </h3>

                    <p>
                        <strong>Description:</strong>
                        <?php echo htmlspecialchars($row["details"]); ?>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <?php echo htmlspecialchars($row["status"]); ?>
                    </p>

                    <p>
                        <strong>Submitted on:</strong>
                        <?php echo htmlspecialchars($row["created_at"]); ?>
                    </p>

                </div>

        <?php

            }

        } else {

        ?>

            <div class="empty-message">

                <h3>No Requests Yet</h3>

                <p>You haven't submitted any assistance requests.</p>

                <a href="seeker_dashboard.php">Request Assistance</a>

            </div>

        <?php

        }

        ?>

    </div>

</body>

</html>
