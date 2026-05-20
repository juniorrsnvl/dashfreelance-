<?php

session_start();
require_once __DIR__ . "/connect.php";

if (!isset($_SESSION['user_id'])) {
    echo "Please login first";
    exit();
}

if ($_SESSION['role'] != 'admin') {
    echo "Access denied";
    exit();
}

$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$total_gigs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM gigs"))['total'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'];
$total_reviews = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM reviews"))['total'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            background: radial-gradient(circle at top, #111 0%, #000 70%);
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            padding: 25px 8%;
            border-bottom: 1px solid #222;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #050505;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
        }

        .logo span, .blue {
            color: #2563EB;
        }

        .nav-links a {
            margin-left: 12px;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            color: white;
            border: 1px solid white;
        }

        .container {
            width: 85%;
            margin: 70px auto;
        }

        h1 {
            text-align: center;
            font-size: 55px;
        }

        .stats-grid {
            margin-top: 50px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .stat-card {
            background-color: #111;
            border: 1px solid #2a2a2a;
            border-radius: 22px;
            padding: 35px;
            text-align: center;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            border-color: #2563EB;
            box-shadow: 0 0 30px rgba(37, 99, 235, 0.25);
        }

        .stat-card h2 {
            font-size: 50px;
            color: #2563EB;
            margin: 10px 0;
        }

        .stat-card p {
            color: #ccc;
            font-size: 18px;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div class="logo">Dash<span>Freelance</span> Admin</div>

    <div class="nav-links">
        <a href="manage_users.php">Manage Users</a>
        <a href="view_gigs.php">View Gigs</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h1>Admin <span class="blue">Dashboard</span></h1>

    <div class="stats-grid">

        <div class="stat-card">
            <p>Total Users</p>
            <h2><?php echo $total_users; ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Gigs</p>
            <h2><?php echo $total_gigs; ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Orders</p>
            <h2><?php echo $total_orders; ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Reviews</p>
            <h2><?php echo $total_reviews; ?></h2>
        </div>

    </div>

</div>

</body>
</html>

