<?php

session_start();

// CHECK ADMIN LOGIN

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php?role=admin");
    exit();
}

include("../model/database.php");

// REQUEST COUNTS

$total_sql = "SELECT COUNT(*) AS total FROM requests";
$total_result = $conn->query($total_sql);
$total_requests = $total_result->fetch_assoc()["total"];

$pending_sql = "SELECT COUNT(*) AS total FROM requests WHERE status = 'Pending'";
$pending_result = $conn->query($pending_sql);
$pending_requests = $pending_result->fetch_assoc()["total"];

$progress_sql = "SELECT COUNT(*) AS total FROM requests
                 WHERE status IN ('On the way', 'Reached', 'Handling')";
$progress_result = $conn->query($progress_sql);
$progress_requests = $progress_result->fetch_assoc()["total"];

$completed_sql = "SELECT COUNT(*) AS total FROM requests WHERE status = 'Completed'";
$completed_result = $conn->query($completed_sql);
$completed_requests = $completed_result->fetch_assoc()["total"];

// FILTERS

$type = isset($_GET["type"]) ? $_GET["type"] : "";
$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT requests.*, users.full_name
        FROM requests
        JOIN users ON requests.user_id = users.id
        WHERE 1=1";

if ($type == "emergency" || $type == "legal") {
    $sql .= " AND requests.request_type = '" . $type . "'";
}

$allowed_statuses = ["Pending", "On the way", "Reached", "Handling", "Completed"];

if (in_array($status, $allowed_statuses)) {
    $sql .= " AND requests.status = '" . $status . "'";
}

$sql .= " ORDER BY requests.created_at DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Assistance Requests - SafeHer</title>

    <link rel="stylesheet" href="assistance_requests.css">

</head>

<body>

    <div class="navbar">

        <h2>SafeHer Admin</h2>

        <a href="../controller/UserController.php?logout=1">Logout</a>

    </div>


    <div class="container">

        <h1>Assistance Requests</h1>

        <p class="subtitle">Monitor all Help Seeker assistance requests.</p>


        <!-- SUMMARY CARDS -->

        <div class="summary">

            <div class="card">
                <h3>Total Requests</h3>
                <p><?php echo $total_requests; ?></p>
            </div>

            <div class="card">
                <h3>Pending</h3>
                <p><?php echo $pending_requests; ?></p>
            </div>

            <div class="card">
                <h3>In Progress</h3>
                <p><?php echo $progress_requests; ?></p>
            </div>

            <div class="card">
                <h3>Completed</h3>
                <p><?php echo $completed_requests; ?></p>
            </div>

        </div>


        <!-- FILTERS -->

        <h2>All Requests</h2>

        <form method="GET" class="filter-form">

            <select name="type">

                <option value="">All Request Types</option>

                <option value="emergency" <?php if ($type == "emergency") echo "selected"; ?>>
                    Emergency
                </option>

                <option value="legal" <?php if ($type == "legal") echo "selected"; ?>>
                    Legal
                </option>

            </select>


            <select name="status">

                <option value="">All Statuses</option>

                <?php foreach ($allowed_statuses as $item) { ?>

                    <option value="<?php echo htmlspecialchars($item); ?>"
                        <?php if ($status == $item) echo "selected"; ?>>

                        <?php echo htmlspecialchars($item); ?>

                    </option>

                <?php } ?>

            </select>


            <button type="submit">Filter</button>

            <a href="assistance_requests.php" class="reset-btn">Reset</a>

        </form>


        <!-- REQUEST TABLE -->

        <div class="table-container">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Help Seeker</th>
                    <th>Request Type</th>
                    <th>Details</th>
                    <th>Assigned Worker</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>


                <?php if ($result && $result->num_rows > 0) { ?>

                    <?php while ($request = $result->fetch_assoc()) { ?>

                        <?php

                        $worker_name = "Not Assigned";

                        $assignment_sql = "SELECT users.full_name
                                           FROM request_assignments
                                           JOIN users ON request_assignments.worker_id = users.id
                                           WHERE request_assignments.request_id = ?
                                           ORDER BY request_assignments.id DESC
                                           LIMIT 1";

                        $assignment_stmt = $conn->prepare($assignment_sql);

                        $assignment_stmt->bind_param("i", $request["id"]);

                        $assignment_stmt->execute();

                        $assignment_result = $assignment_stmt->get_result();

                        if ($assignment_result->num_rows > 0) {

                            $worker = $assignment_result->fetch_assoc();

                            $worker_name = $worker["full_name"];

                        }

                        ?>


                        <tr>

                            <td><?php echo $request["id"]; ?></td>

                            <td><?php echo htmlspecialchars($request["full_name"]); ?></td>

                            <td><?php echo ucfirst($request["request_type"]); ?></td>

                            <td><?php echo nl2br(htmlspecialchars($request["details"])); ?></td>

                            <td><?php echo htmlspecialchars($worker_name); ?></td>

                            <td><?php echo htmlspecialchars($request["status"]); ?></td>

                            <td><?php echo htmlspecialchars($request["created_at"]); ?></td>

                        </tr>


                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="7">No assistance requests found.</td>
                    </tr>

                <?php } ?>

            </table>

        </div>


        <a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>

    </div>

</body>

</html>
