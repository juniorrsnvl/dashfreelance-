<?php

session_start();
include "connect.php";

if (!isset($_SESSION['user_id'])) {
    echo "Please login first";
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT orders.order_id, gigs.title, gigs.price
        FROM orders
        INNER JOIN gigs ON orders.gig_id = gigs.gig_id
        WHERE orders.client_id = '$user_id'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: radial-gradient(circle at top, #111 0%, #000 70%);
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            width: 100%;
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

        .logo span, .blue { color: #2563EB; }

        .nav-links a {
            margin-left: 12px;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .outline-btn {
            border: 1px solid white;
            color: white;
        }

        .blue-btn {
            background-color: #2563EB;
            color: white;
        }

        .white-btn {
            background-color: white;
            color: black;
        }

        .container {
            width: 85%;
            margin: 70px auto;
        }

        .page-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .page-title h1 {
            font-size: 55px;
        }

        .page-title p {
            color: #aaa;
        }

        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .order-card {
            background-color: #111;
            border: 1px solid #2a2a2a;
            border-radius: 22px;
            padding: 30px;
            transition: 0.3s;
        }

        .order-card:hover {
            transform: translateY(-8px);
            border-color: #2563EB;
            box-shadow: 0 0 30px rgba(37, 99, 235, 0.25);
        }

        .price {
            color: #2563EB;
            font-size: 26px;
            font-weight: bold;
        }

        .review-btn {
            display: inline-block;
            margin-top: 20px;
            background-color: white;
            color: black;
            padding: 13px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .review-btn:hover {
            background-color: #2563EB;
            color: white;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div class="logo">Dash<span>Freelance</span></div>

    <div class="nav-links">
        <a href="index.php" class="outline-btn">Home</a>
        <a href="view_gigs.php" class="outline-btn">View Gigs</a>
        <a href="post_gig.php" class="blue-btn">Post Gig</a>
        <a href="logout.php" class="white-btn">Logout</a>
    </div>
</div>

<div class="container">

    <div class="page-title">
        <h1>My <span class="blue">Orders</span></h1>
        <p>View the gigs you have hired and leave reviews.</p>
    </div>

    <div class="orders-grid">

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <div class="order-card">

                    <h2><?php echo $row['title']; ?></h2>

                    <p>Order ID: <?php echo $row['order_id']; ?></p>

                    <p class="price">R <?php echo $row['price']; ?></p>

                    <a href="add_review.php?order_id=<?php echo $row['order_id']; ?>" class="review-btn">
                        Leave Review
                    </a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="order-card">
                <h2>No orders yet</h2>
                <p>You have not hired any gigs yet.</p>
                <a href="view_gigs.php" class="review-btn">Browse Gigs</a>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>