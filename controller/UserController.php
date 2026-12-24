<?php

session_start();

include "../model/database.php";
include "../model/User.php";


// USER LOGOUT

if (isset($_GET["logout"])) {
    setcookie("safeher_user", "", time() - 3600, "/");
    session_unset();
    session_destroy();
    header("Location: ../view/index.php");

    exit();

}


// USER REGISTRATION

if (isset($_POST["register"])) {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];


    // Required field validation

    if (empty($full_name) || empty($email) || empty($phone) ||
        empty($password) || empty($confirm_password)) {

        header("Location: ../view/register.php?error=empty");
        exit();

    }


    // Email validation

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        header("Location: ../view/register.php?error=email_format");
        exit();

    }


    // Phone number validation

    if (!preg_match("/^[0-9]{11}$/", $phone)) {

        header("Location: ../view/register.php?error=phone");
        exit();

    }


    // Password length validation

    if (strlen($password) < 6) {

        header("Location: ../view/register.php?error=password_length");
        exit();

    }


    // Capital letter validation

    if (!preg_match("/[A-Z]/", $password)) {

        header("Location: ../view/register.php?error=capital");
        exit();

    }


    // Small letter validation

    if (!preg_match("/[a-z]/", $password)) {

        header("Location: ../view/register.php?error=small");
        exit();

    }


    // Number validation

    if (!preg_match("/[0-9]/", $password)) {

        header("Location: ../view/register.php?error=number");
        exit();

    }


    // Special character validation

    if (!preg_match("/[^A-Za-z0-9]/", $password)) {

        header("Location: ../view/register.php?error=special");
        exit();

    }


    // Password confirmation

    if ($password != $confirm_password) {

        header("Location: ../view/register.php?error=confirm");
        exit();

    }


    // Save user in database

    $result = registerUser($conn, $full_name, $email, $phone, $password);

    if ($result == "success") {

        header("Location: ../view/register.php?success=1");
        exit();

    }
    else if ($result == "email") {

        header("Location: ../view/register.php?error=duplicate");
        exit();

    }
    else {

        header("Location: ../view/register.php?error=failed");
        exit();

    }

}


// USER LOGIN

if (isset($_POST["login"])) {

    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    $user = loginUser($conn, $email, $password, $role);

    if ($user != false) {

         session_regenerate_id(true);

 
    if (isset($_COOKIE["safeher_user"])) {
        $_SESSION["welcome_back"] = true;
    } else {
        $_SESSION["welcome_back"] = false;
    }

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["role"] = $user["role"];

        setcookie("safeher_user", $user["full_name"], time() + (86400 * 30), "/");

        if ($role == "admin") {

            header("Location: ../view/admin_dashboard.php");

        }
        else if ($role == "responder") {

            header("Location: ../view/responder_dashboard.php");

        }
        else if ($role == "legal_advisor") {

            header("Location: ../view/advisor_dashboard.php");

        }
        else {

            header("Location: ../view/seeker_dashboard.php");

        }

        exit();

    }
    else {

        header("Location: ../view/login.php?role=" . urlencode($role) . "&error=1");

        exit();

    }

}



// SUBMIT HELP REQUEST

if (isset($_POST["submit_request"])) {

    $is_ajax = isset($_POST["ajax"]);

    // Check Help Seeker login
    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "help_seeker") {

        if ($is_ajax) {
            header("Content-Type: application/json");
            echo json_encode(array(
                "status" => "error",
                "message" => "Please login first."
            ));
            exit();
        }

        header("Location: ../view/login.php?role=help_seeker");
        exit();
    }

    $user_id = $_SESSION["user_id"];
    $request_type = $_POST["request_type"];
    $details = trim($_POST["details"]);

    // Check empty details
    if (empty($details)) {

        if ($is_ajax) {
            header("Content-Type: application/json");
            echo json_encode(array(
                "status" => "error",
                "message" => "Please enter your details."
            ));
            exit();
        }

        header("Location: ../view/ask_help.php?type=" . $request_type . "&error=empty");
        exit();
    }

    // Check request type
    if ($request_type != "emergency" && $request_type != "legal") {

        if ($is_ajax) {
            header("Content-Type: application/json");
            echo json_encode(array(
                "status" => "error",
                "message" => "Invalid request type."
            ));
            exit();
        }

        header("Location: ../view/seeker_dashboard.php");
        exit();
    }

    // Insert request into database
    $sql = "INSERT INTO requests (user_id, request_type, details)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("iss", $user_id, $request_type, $details);

    if ($stmt->execute()) {

        if ($is_ajax) {
            header("Content-Type: application/json");
            echo json_encode(array(
                "status" => "success",
                "message" => "Your assistance request has been submitted successfully!"
            ));
            exit();
        }

        header("Location: ../view/seeker_dashboard.php?success=1");
        exit();

    } else {

        if ($is_ajax) {
            header("Content-Type: application/json");
            echo json_encode(array(
                "status" => "error",
                "message" => "Something went wrong. Please try again."
            ));
            exit();
        }

        echo "Error submitting request.";
    }
}



// ADMIN CREATES RESPONDER

if (isset($_POST["create_responder"])) {

    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
        header("Location: ../view/login.php?role=admin");
        exit();
    }

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if (empty($full_name) || empty($email) ||
        empty($phone) || empty($password)) {

        header("Location: ../view/manage_responders.php?error=1");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $role = "responder";

    $sql = "INSERT INTO users
            (full_name, email, phone, password, role, account_status)
            VALUES (?, ?, ?, ?, ?, 'Active')";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssss",
        $full_name,
        $email,
        $phone,
        $hashed_password,
        $role
    );

    if ($stmt->execute()) {

        header("Location: ../view/manage_responders.php?success=1");
        exit();

    } else {

        header("Location: ../view/manage_responders.php?error=1");
        exit();

    }
}


// ADMIN CREATES LEGAL ADVISOR

if (isset($_POST["create_advisor"])) {

    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
        header("Location: ../view/login.php?role=admin");
        exit();
    }

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if (empty($full_name) || empty($email) ||
        empty($phone) || empty($password)) {

        header("Location: ../view/manage_advisors.php?error=1");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $role = "legal_advisor";

    $sql = "INSERT INTO users
            (full_name, email, phone, password, role, account_status)
            VALUES (?, ?, ?, ?, ?, 'Active')";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssss",
        $full_name,
        $email,
        $phone,
        $hashed_password,
        $role
    );

    if ($stmt->execute()) {

        header("Location: ../view/manage_advisors.php?success=1");
        exit();

    } else {

        header("Location: ../view/manage_advisors.php?error=1");
        exit();

    }
}


// RESPONDER ACCEPTS AN EMERGENCY REQUEST


if (isset($_POST["accept_emergency"])) {

    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "responder") {

        header("Location: ../view/login.php?role=responder");
        exit();

    }

    $request_id = (int) $_POST["request_id"];
    $worker_id = $_SESSION["user_id"];

    // Start transaction

    $conn->begin_transaction();

    // Lock request while checking availability

    $sql = "SELECT id FROM requests
            WHERE id = ?
            AND request_type = 'emergency'
            AND status = 'Pending'
            FOR UPDATE";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $request_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        // Check whether another responder already accepted it

        $sql = "SELECT id FROM request_assignments
                WHERE request_id = ?
                AND worker_role = 'responder'";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $request_id);
        $stmt->execute();

        $assignment = $stmt->get_result();

        if ($assignment->num_rows == 0) {

            // Assign request to this responder

            $sql = "INSERT INTO request_assignments
                    (request_id, worker_id, worker_role, status)
                    VALUES (?, ?, 'responder', 'On the way')";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $request_id, $worker_id);

            if ($stmt->execute()) {

                // Update main request status

                $sql = "UPDATE requests
                        SET status = 'On the way'
                        WHERE id = ?";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $request_id);

                if ($stmt->execute()) {

                    $conn->commit();

                    header("Location: ../view/responder_dashboard.php?success=accepted");
                    exit();

                }

            }

        }

    }

    // Rollback if already accepted or an operation failed

    $conn->rollback();

    header("Location: ../view/responder_dashboard.php?error=unavailable");
    exit();

}


// RESPONDER UPDATES EMERGENCY STATUS

if (isset($_POST["update_emergency"])) {

    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "responder") {

        header("Location: ../view/login.php?role=responder");
        exit();

    }

    $request_id = (int) $_POST["request_id"];
    $worker_id = $_SESSION["user_id"];
    $status = $_POST["status"];

    // Validate status

    if ($status != "On the way" &&
        $status != "Reached" &&
        $status != "Completed") {

        header("Location: ../view/responder_dashboard.php");
        exit();

    }

    $conn->begin_transaction();

    // Check whether this responder owns the assignment

    $sql = "SELECT id FROM request_assignments
            WHERE request_id = ?
            AND worker_id = ?
            AND worker_role = 'responder'
            AND status != 'Completed'
            FOR UPDATE";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $request_id, $worker_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        // Update assignment status

        $sql = "UPDATE request_assignments
                SET status = ?,
                completed_at = CASE
                    WHEN ? = 'Completed' THEN NOW()
                    ELSE NULL
                END
                WHERE request_id = ?
                AND worker_id = ?
                AND worker_role = 'responder'
                AND status != 'Completed'";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssii",
            $status,
            $status,
            $request_id,
            $worker_id
        );

        if ($stmt->execute()) {

            // Update main request status

            $sql = "UPDATE requests
                    SET status = ?
                    WHERE id = ?
                    AND request_type = 'emergency'";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $status, $request_id);

            if ($stmt->execute()) {

                $conn->commit();

                header("Location: ../view/responder_dashboard.php?success=updated");
                exit();

            }

        }

    }

    $conn->rollback();

    header("Location: ../view/responder_dashboard.php?error=update");
    exit();

}




// LEGAL ADVISOR ACCEPTS A REQUEST

if (isset($_POST["accept_legal"])) {

    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "legal_advisor") {

        header("Location: ../view/login.php?role=legal_advisor");
        exit();

    }

    $request_id = (int) $_POST["request_id"];
    $worker_id = $_SESSION["user_id"];

    // Start transaction

    $conn->begin_transaction();

    // Lock request while checking availability

    $sql = "SELECT id FROM requests
            WHERE id = ?
            AND request_type = 'legal'
            AND status = 'Pending'
            FOR UPDATE";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $request_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        // Check whether another legal advisor already accepted it

        $sql = "SELECT id FROM request_assignments
                WHERE request_id = ?
                AND worker_role = 'legal_advisor'";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $request_id);
        $stmt->execute();

        $assignment = $stmt->get_result();

        if ($assignment->num_rows == 0) {

            // Assign request to this legal advisor

            $sql = "INSERT INTO request_assignments
                    (request_id, worker_id, worker_role, status)
                    VALUES (?, ?, 'legal_advisor', 'Handling')";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $request_id, $worker_id);

            if ($stmt->execute()) {

                // Update main request status

                $sql = "UPDATE requests
                        SET status = 'Handling'
                        WHERE id = ?";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $request_id);

                if ($stmt->execute()) {

                    $conn->commit();

                    header("Location: ../view/advisor_dashboard.php?success=accepted");
                    exit();

                }

            }

        }

    }

    // Rollback if already accepted or an operation failed

    $conn->rollback();

    header("Location: ../view/advisor_dashboard.php?error=unavailable");
    exit();

}



// LEGAL ADVISOR UPDATES REQUEST STATUS

if (isset($_POST["update_legal"])) {

    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "legal_advisor") {

        header("Location: ../view/login.php?role=legal_advisor");
        exit();

    }

    $request_id = (int) $_POST["request_id"];
    $worker_id = $_SESSION["user_id"];
    $status = $_POST["status"];

    // Validate status

    if ($status != "Handling" &&
        $status != "Completed") {

        header("Location: ../view/advisor_dashboard.php");
        exit();

    }

    $conn->begin_transaction();

    // Check whether this legal advisor owns the assignment

    $sql = "SELECT id FROM request_assignments
            WHERE request_id = ?
            AND worker_id = ?
            AND worker_role = 'legal_advisor'
            AND status != 'Completed'
            FOR UPDATE";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $request_id, $worker_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        // Update assignment status

        $sql = "UPDATE request_assignments
                SET status = ?,
                completed_at = CASE
                    WHEN ? = 'Completed' THEN NOW()
                    ELSE NULL
                END
                WHERE request_id = ?
                AND worker_id = ?
                AND worker_role = 'legal_advisor'
                AND status != 'Completed'";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssii",
            $status,
            $status,
            $request_id,
            $worker_id
        );

        if ($stmt->execute()) {

            // Update main request status

            $sql = "UPDATE requests
                    SET status = ?
                    WHERE id = ?
                    AND request_type = 'legal'";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $status, $request_id);

            if ($stmt->execute()) {

                $conn->commit();

                header("Location: ../view/advisor_dashboard.php?success=updated");
                exit();

            }

        }

    }

    $conn->rollback();

    header("Location: ../view/advisor_dashboard.php?error=update");
    exit();

}


// ADMIN ACTIVATES OR DEACTIVATES ACCOUNTS

if (isset($_POST["change_account_status"])) {

    // Only Admin can change account status

    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
        header("Location: ../view/login.php?role=admin");
        exit();
    }

    $user_id = $_POST["user_id"];
    $role = $_POST["role"];
    $status = $_POST["account_status"];

    // Allow only these roles

    if ($role != "help_seeker" &&
        $role != "responder" &&
        $role != "legal_advisor") {

        header("Location: ../view/admin_dashboard.php");
        exit();
    }

    // Validate account status

    if ($status != "Active" && $status != "Inactive") {
        header("Location: ../view/admin_dashboard.php");
        exit();
    }

    // Update account status

    $sql = "UPDATE users
            SET account_status = ?
            WHERE id = ? AND role = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sis", $status, $user_id, $role);

    if ($stmt->execute()) {

        if ($role == "help_seeker") {
            header("Location: ../view/manage_seekers.php?success=status");
        }
        else if ($role == "responder") {
            header("Location: ../view/manage_responders.php?success=status");
        }
        else {
            header("Location: ../view/manage_advisors.php?success=status");
        }

        exit();

    } else {

        header("Location: ../view/admin_dashboard.php?error=status");
        exit();

    }
}
?>
