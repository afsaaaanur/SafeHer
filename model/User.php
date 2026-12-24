<?php

// USER LOGIN

function loginUser($conn, $email, $password, $role) {

    $sql = "SELECT * FROM users
            WHERE email = ?
            AND role = ?
            AND account_status = 'Active'";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ss", $email, $role);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            return $user;

        }

    }

    return false;

}


// USER REGISTRATION

function registerUser($conn, $full_name, $email, $phone, $password) {

    // Check whether email already exists

    $sql = "SELECT id FROM users WHERE email = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        return "email";

    }

    // Hash the password

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $role = "help_seeker";

    // Insert new Help Seeker

    $sql = "INSERT INTO users (full_name, email, phone, password, role)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sssss", $full_name, $email, $phone, $hashed_password, $role);

    if ($stmt->execute()) {

        return "success";

    }
    else {

        return "failed";

    }

}

?>
