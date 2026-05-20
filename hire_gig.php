<?php

session_start();
include "connect.php";

if (!isset($_SESSION['user_id'])) {
    echo "Please login first";
    exit();
}

$client_id = $_SESSION['user_id'];
$gig_id = $_GET['id'];

if (!isset($_GET['id'])) {

    die("Invalid gig");

}

$gig_id = $_GET['id'];

$check_gig = "SELECT * FROM gigs WHERE gig_id = '$gig_id'";

$gig_result = mysqli_query($conn, $check_gig);

if (mysqli_num_rows($gig_result) == 0) {

    die("Gig not found");

}if (!isset($_GET['id'])) {

    die("Invalid gig");

}

$gig_id = $_GET['id'];

$check_gig = "SELECT * FROM gigs WHERE gig_id = '$gig_id'";

$gig_result = mysqli_query($conn, $check_gig);

if (mysqli_num_rows($gig_result) == 0) {

    die("Gig not found");

}

$sql = "INSERT INTO orders (client_id, gig_id)
        VALUES ('$client_id', '$gig_id')";

if (mysqli_query($conn, $sql)) {
    $message = "Gig hired successfully!";
} else {
    $message = "Error hiring gig: " . mysqli_error($conn);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hire Gig</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at center, #111 0%, #000 70%);
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            background-color: #111;
            border: 1px solid #333;
            border-radius: 24px;
            padding: 50px;
            text-align: center;
            width: 420px;
            box-shadow: 0 0 35px rgba(37, 99, 235, 0.15);
        }

        h2 {
            color: #2563EB;
        }

        a {
            display: inline-block;
            margin-top: 25px;
            background-color: white;
            color: black;
            padding: 14px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            background-color: #2563EB;
            color: white;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2><?php echo $message; ?></h2>
        <p>Your order has been saved in the system.</p>

        <a href="view_gigs.php">Back to Gigs</a>
    </div>

</body>
</html>

