<?php

$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {

    die("Connection failed: " . $conn->connect_error);

}

$conn->query("CREATE DATABASE IF NOT EXISTS safeher_db");

$conn->select_db("safeher_db");

#echo "Database connected successfully!";

?>
