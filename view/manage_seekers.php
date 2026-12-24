<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php?role=admin");
    exit();
}

include "../model/database.php";

$sql = "SELECT users.*,
        (SELECT COUNT(*) FROM requests
         WHERE requests.user_id = users.id) AS total_requests,

        (SELECT COUNT(*) FROM requests
         WHERE requests.user_id = users.id
         AND request_type = 'emergency') AS emergency_requests,

        (SELECT COUNT(*) FROM requests
         WHERE requests.user_id = users.id
         AND request_type = 'legal') AS legal_requests

        FROM users
        WHERE users.role = 'help_seeker'
        ORDER BY users.id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Help Seekers</title>
    <link rel="stylesheet" href="manage_seekers.css">
</head>

<body>

<nav>
    <h2>SafeHer Admin</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="../controller/UserController.php?logout=1"
   onclick="return confirmLogout();">
    Logout
</a>
</nav>

<div class="container">

    <h1>Manage Help Seekers</h1>
    <p>View and manage registered Help Seeker accounts.</p>

    <?php if (isset($_GET["success"])) { ?>
        <p class="success">Account status updated successfully.</p>
    <?php } ?>

    <div class="table-card">

        <h2>Help Seeker Accounts</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Total Requests</th>
                <th>Emergency</th>
                <th>Legal</th>
                <th>Account Status</th>
                <th>Actions</th>
            </tr>

            <?php while ($user = $result->fetch_assoc()) { ?>

            <tr>

                <td><?php echo $user["id"]; ?></td>

                <td><?php echo htmlspecialchars($user["full_name"]); ?></td>

                <td><?php echo htmlspecialchars($user["email"]); ?></td>

                <td><?php echo htmlspecialchars($user["phone"]); ?></td>

                <td><?php echo $user["total_requests"]; ?></td>

                <td><?php echo $user["emergency_requests"]; ?></td>

                <td><?php echo $user["legal_requests"]; ?></td>

                <td>
                    <?php echo htmlspecialchars($user["account_status"]); ?>
                </td>

                <td>

                    <form action="../controller/UserController.php" method="POST">

                        <input type="hidden" name="user_id"
                               value="<?php echo $user["id"]; ?>">

                        <input type="hidden" name="role"
                               value="help_seeker">

                        <?php if ($user["account_status"] == "Active") { ?>

                            <input type="hidden" name="account_status"
                                   value="Inactive">

                            <button type="submit" name="change_account_status"
                                    class="deactivate-btn">
                                Deactivate
                            </button>

                        <?php } else { ?>

                            <input type="hidden" name="account_status"
                                   value="Active">

                            <button type="submit" name="change_account_status"
                                    class="activate-btn">
                                Activate
                            </button>

                        <?php } ?>

                    </form>

                </td>

            </tr>

            <tr>
                <td colspan="9">

                    <details>
                        <summary>View Assistance History</summary>

                        <?php

                        $user_id = $user["id"];

                        $history_sql = "SELECT * FROM requests
                                        WHERE user_id = ?
                                        ORDER BY id DESC";

                        $history_stmt = $conn->prepare($history_sql);
                        $history_stmt->bind_param("i", $user_id);
                        $history_stmt->execute();

                        $history_result = $history_stmt->get_result();

                        ?>

                        <?php if ($history_result->num_rows > 0) { ?>

                            <table class="history-table">

                                <tr>
                                    <th>Request ID</th>
                                    <th>Type</th>
                                    <th>Details</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>

                                <?php while ($request = $history_result->fetch_assoc()) { ?>

                                <tr>
                                    <td><?php echo $request["id"]; ?></td>

                                    <td><?php echo htmlspecialchars($request["request_type"]); ?></td>

                                    <td><?php echo htmlspecialchars($request["details"]); ?></td>

                                    <td><?php echo htmlspecialchars($request["status"]); ?></td>

                                    <td><?php echo $request["created_at"]; ?></td>
                                </tr>

                                <?php } ?>

                            </table>

                        <?php } else { ?>

                            <p>This Help Seeker has not submitted any requests.</p>

                        <?php } ?>

                    </details>

                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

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