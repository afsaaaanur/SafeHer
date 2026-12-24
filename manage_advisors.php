<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php?role=admin");
    exit();
}

include "../model/database.php";

$sql = "SELECT users.*,
        requests.status AS work_status,
        seeker.full_name AS seeker_name,
        requests.details AS request_details

        FROM users

        LEFT JOIN request_assignments
        ON request_assignments.id = (
            SELECT MAX(ra.id)
            FROM request_assignments ra
            WHERE ra.worker_id = users.id
            AND ra.worker_role = 'legal_advisor'
            AND ra.status != 'Completed'
        )

        LEFT JOIN requests
        ON requests.id = request_assignments.request_id

        LEFT JOIN users AS seeker
        ON seeker.id = requests.user_id

        WHERE users.role = 'legal_advisor'
        ORDER BY users.id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Legal Advisors</title>
    <link rel="stylesheet" href="manage_advisors.css">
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

    <h1>Manage Legal Advisors</h1>

    <?php if (isset($_GET["success"])) { ?>
        <p class="success">Operation completed successfully.</p>
    <?php } ?>

    <div class="form-card">

        <h2>Create Legal Advisor</h2>

        <form action="../controller/UserController.php" method="POST">

            <input type="text" name="full_name"
                   placeholder="Full Name" required>

            <input type="email" name="email"
                   placeholder="Email" required>

            <input type="text" name="phone"
                   placeholder="Phone Number" required>

            <input type="password" name="password"
                   placeholder="Password" required>

            <button type="submit" name="create_advisor">
                Create Legal Advisor
            </button>

        </form>

    </div>

    <div class="table-card">

        <h2>Legal Advisor Accounts and Current Activities</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Account Status</th>
                <th>Current Activity</th>
                <th>Help Seeker</th>
                <th>Request Details</th>
                <th>Action</th>
            </tr>

            <?php while ($user = $result->fetch_assoc()) { ?>

            <tr>

                <td><?php echo $user["id"]; ?></td>

                <td><?php echo htmlspecialchars($user["full_name"]); ?></td>

                <td><?php echo htmlspecialchars($user["email"]); ?></td>

                <td><?php echo htmlspecialchars($user["phone"]); ?></td>

                <td><?php echo htmlspecialchars($user["account_status"]); ?></td>

                <td>
                    <?php
                    if ($user["account_status"] == "Inactive") {
                        echo "Inactive";
                    } else if ($user["work_status"] == NULL) {
                        echo "Available";
                    } else {
                        echo htmlspecialchars($user["work_status"]);
                    }
                    ?>
                </td>

                <td>
                    <?php echo $user["seeker_name"]
                        ? htmlspecialchars($user["seeker_name"])
                        : "None"; ?>
                </td>

                <td>
                    <?php echo $user["request_details"]
                        ? htmlspecialchars($user["request_details"])
                        : "None"; ?>
                </td>

                <td>

                    <form action="../controller/UserController.php" method="POST">

                        <input type="hidden" name="user_id"
                               value="<?php echo $user["id"]; ?>">

                        <input type="hidden" name="role"
                               value="legal_advisor">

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