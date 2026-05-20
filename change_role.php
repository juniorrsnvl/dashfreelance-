<?php

session_start();

include "connect.php";

if (!isset($_SESSION['user_id'])) {
    echo "Please login first";
    exit();
}

if ($_SESSION['role'] != 'admin') {
    echo "Access denied";
    exit();
}

$id = $_GET['id'];

$new_role = $_GET['role'];

$sql = "UPDATE users SET role = '$new_role' WHERE user_id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: manage_users.php");
} else {
    echo "Error updating user role";
}

?>

