
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "responder") {
    header("Location: login.php?role=responder");
    exit();
}

include "../model/database.php";

$responder_id = $_SESSION["user_id"];

?>

<!DOCTYPE html>
<html>

<head>

    <title>Emergency Responder Dashboard</title>

    <link rel="stylesheet" href="responder_dashboard.css">

</head>

<body>

    <div class="navbar">

        <h2>SafeHer Responder</h2>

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

        <p>Emergency Responder Dashboard</p>


        <!-- EMERGENCY REQUESTS -->

        <div class="dashboard-card">

            <h3>Emergency Requests</h3>

            <?php

            $sql = "SELECT requests.*, users.full_name,
                    request_assignments.worker_id,
                    responders.full_name AS responder_name,
                    request_assignments.status AS assignment_status

                    FROM requests

                    JOIN users
                    ON requests.user_id = users.id

                    LEFT JOIN request_assignments
                    ON requests.id = request_assignments.request_id
                    AND request_assignments.worker_role = 'responder'

                    LEFT JOIN users AS responders
                    ON request_assignments.worker_id = responders.id

                    WHERE requests.request_type = 'emergency'
                    AND requests.status != 'Completed'

                    ORDER BY requests.created_at DESC";

            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

            ?>

                    <div class="request">

                        <h4>
                            Emergency Request #<?php echo $row["id"]; ?>
                        </h4>

                        <p>
                            <b>Help Seeker:</b>
                            <?php echo htmlspecialchars($row["full_name"]); ?>
                        </p>

                        <p>
                            <b>Emergency Details:</b>
                            <?php echo htmlspecialchars($row["details"]); ?>
                        </p>

                        <p>
                            <b>Date:</b>
                            <?php echo htmlspecialchars($row["created_at"]); ?>
                        </p>


                        <?php if ($row["worker_id"] != NULL) { ?>

                            <?php if ($row["worker_id"] == $responder_id) { ?>

                                <p>
                                    <b>Status:</b> Accepted by You
                                </p>

                                <p>
                                    You are handling this emergency request.
                                </p>

                            <?php } else { ?>

                                <p>
                                    <b>Accepted By:</b>
                                    <?php echo htmlspecialchars($row["responder_name"]); ?>
                                </p>

                                <p>
                                    <b>Status:</b>
                                    <?php echo htmlspecialchars($row["assignment_status"]); ?>
                                </p>

                                <p>
                                    Another responder is handling this request.
                                </p>

                            <?php } ?>

                        <?php } else { ?>

                            <p>No responder has accepted this request yet.</p>

                            <form class="acceptForm"
                                  method="POST"
                                  action="../controller/UserController.php">

                                <input type="hidden"
                                       name="request_id"
                                       value="<?php echo $row["id"]; ?>">

                                <input type="hidden"
                                       name="accept_emergency"
                                       value="1">

                                <button type="submit">
                                    Accept Request
                                </button>

                            </form>

                            <p class="ajaxMessage"></p>

                        <?php } ?>

                    </div>

            <?php

                }

            } else {

                echo "<p>No emergency requests available.</p>";

            }

            ?>

        </div>



        <!-- MY ACCEPTED REQUESTS -->

        <div class="dashboard-card">

            <h3>My Accepted Requests</h3>

            <?php

            $sql = "SELECT requests.*, users.full_name,
                    request_assignments.status AS assignment_status

                    FROM request_assignments

                    JOIN requests
                    ON request_assignments.request_id = requests.id

                    JOIN users
                    ON requests.user_id = users.id

                    WHERE request_assignments.worker_id = ?
                    AND request_assignments.worker_role = 'responder'
                    AND request_assignments.status != 'Completed'

                    ORDER BY request_assignments.assigned_at DESC";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param("i", $responder_id);

            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

            ?>

                    <div class="request">

                        <h4>
                            Emergency Request #<?php echo $row["id"]; ?>
                        </h4>

                        <p>
                            <b>Help Seeker:</b>
                            <?php echo htmlspecialchars($row["full_name"]); ?>
                        </p>

                        <p>
                            <b>Emergency Details:</b>
                            <?php echo htmlspecialchars($row["details"]); ?>
                        </p>

                        <p>
                            <b>Status:</b>
                            <?php echo htmlspecialchars($row["assignment_status"]); ?>
                        </p>


                        <form class="updateForm"
                              method="POST"
                              action="../controller/UserController.php">

                            <input type="hidden"
                                   name="request_id"
                                   value="<?php echo $row["id"]; ?>">

                            <input type="hidden"
                                   name="update_emergency"
                                   value="1">

                            <select name="status" required>

                                <option value="">Update Status</option>

                                <option value="On the way">
                                    On the way
                                </option>

                                <option value="Reached">
                                    Reached
                                </option>

                                <option value="Completed">
                                    Completed
                                </option>

                            </select>

                            <button type="submit">
                                Update Status
                            </button>

                        </form>

                        <p class="ajaxMessage"></p>

                    </div>

            <?php

                }

            } else {

                echo "<p>You have not accepted any requests.</p>";

            }

            $stmt->close();

            ?>

        </div>


        <!-- COMPLETED REQUESTS -->

        <div class="dashboard-card">

            <h3>Completed Requests</h3>

            <?php

            $sql = "SELECT requests.*, users.full_name,
                    request_assignments.completed_at

                    FROM request_assignments

                    JOIN requests
                    ON request_assignments.request_id = requests.id

                    JOIN users
                    ON requests.user_id = users.id

                    WHERE request_assignments.worker_id = ?
                    AND request_assignments.worker_role = 'responder'
                    AND request_assignments.status = 'Completed'

                    ORDER BY request_assignments.completed_at DESC";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param("i", $responder_id);

            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

            ?>

                    <div class="request">

                        <h4>
                            Emergency Request #<?php echo $row["id"]; ?>
                        </h4>

                        <p>
                            <b>Help Seeker:</b>
                            <?php echo htmlspecialchars($row["full_name"]); ?>
                        </p>

                        <p>
                            <b>Details:</b>
                            <?php echo htmlspecialchars($row["details"]); ?>
                        </p>

                        <p>
                            <b>Status:</b> Completed
                        </p>

                        <p>
                            <b>Completed At:</b>
                            <?php echo htmlspecialchars($row["completed_at"]); ?>
                        </p>

                    </div>

            <?php

                }

            } else {

                echo "<p>No completed requests yet.</p>";

            }

            $stmt->close();

            ?>

        </div>

    </div>


    <!-- LOGOUT CONFIRMATION -->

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


    <script src="ajax.js"></script>

</body>

</html>
