<?php

include "connect.php";

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$sql = "SELECT gigs.*, users.name 
        FROM gigs
        INNER JOIN users ON gigs.freelancer_id = users.user_id
        WHERE gigs.title LIKE '%$search%' 
        OR gigs.description LIKE '%$search%'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>DashFreelance - Gigs</title>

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

        .logo span, .blue {
            color: #2563EB;
        }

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

        .hero {
            text-align: center;
            padding: 70px 20px 40px;
        }

        .hero h1 {
            font-size: 55px;
            margin-bottom: 10px;
        }

        .hero p {
            color: #aaa;
            font-size: 18px;
        }

        .search-box {
            width: 85%;
            margin: 0 auto 30px;
            display: flex;
            gap: 12px;
        }

        .search-box input {
            flex: 1;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #333;
            background-color: #111;
            color: white;
            outline: none;
        }

        .search-box button {
            padding: 15px 25px;
            border-radius: 12px;
            border: none;
            background-color: white;
            color: black;
            font-weight: bold;
            cursor: pointer;
        }

        .search-box button:hover {
            background-color: #2563EB;
            color: white;
        }

        .gigs-container {
            width: 85%;
            margin: 30px auto 80px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .gig-card {
            background-color: #111;
            border: 1px solid #2a2a2a;
            border-radius: 22px;
            padding: 30px;
            min-height: 300px;
            transition: 0.3s;
        }

        .gig-card:hover {
            transform: translateY(-8px);
            border-color: #2563EB;
            box-shadow: 0 0 30px rgba(37, 99, 235, 0.25);
        }

        .freelancer-name {
            color: #888;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .description {
            color: #ccc;
            line-height: 1.5;
        }

        .price {
            font-size: 28px;
            color: #2563EB;
            font-weight: bold;
            margin: 25px 0;
        }

        .reviews {
            margin: 20px 0;
            color: #ccc;
            font-size: 14px;
        }

        .reviews p {
            border-top: 1px solid #333;
            padding-top: 10px;
        }

        .hire-btn {
            background-color: white;
            color: black;
            padding: 14px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
        }

        .hire-btn:hover {
            background-color: #2563EB;
            color: white;
        }

        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                gap: 20px;
            }

            .nav-links a {
                display: inline-block;
                margin: 5px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .search-box {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="navbar">
    <div class="logo">Dash<span>Freelance</span></div>

    <div class="nav-links">
        <a href="index.php" class="outline-btn">Home</a>
        <a href="post_gig.php" class="outline-btn">Post Gig</a>
        <a href="my_orders.php" class="outline-btn">My Orders</a>
        <a href="manage_users.php" class="blue-btn">Admin</a>
        <a href="logout.php" class="white-btn">Logout</a>
    </div>
</div>

<div class="hero">
    <h1>Available <span class="blue">Gigs</span></h1>
    <p>Browse services posted by South African freelancers.</p>
</div>

<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search gigs..." value="<?php echo $search; ?>">
    <button type="submit">Search</button>
</form>

<div class="gigs-container">

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <div class="gig-card">

                <h2><?php echo $row['title']; ?></h2>

                <p class="freelancer-name">
                    Posted by: <?php echo $row['name']; ?>
                </p>

                <p class="description">
                    <?php echo $row['description']; ?>
                </p>

                <div class="price">
                    R <?php echo $row['price']; ?>
                </div>

                <?php
                $gig_id = $row['gig_id'];

                $review_sql = "SELECT reviews.rating, reviews.comment 
                               FROM reviews
                               INNER JOIN orders ON reviews.order_id = orders.order_id
                               WHERE orders.gig_id = '$gig_id'";

                $review_result = mysqli_query($conn, $review_sql);
                ?>

                <div class="reviews">
                    <strong>Reviews:</strong>

                    <?php while ($review = mysqli_fetch_assoc($review_result)) { ?>

                        <p>
                            ⭐ <?php echo $review['rating']; ?>/5 <br>
                            "<?php echo $review['comment']; ?>"
                        </p>

                    <?php } ?>
                </div>

                <a href="hire_gig.php?id=<?php echo $row['gig_id']; ?>" class="hire-btn">
                    Hire Freelancer
                </a>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="gig-card">
            <h2>No gigs found</h2>
            <p class="description">Try searching for another service or post a new gig.</p>
            <a href="post_gig.php" class="hire-btn">Post a Gig</a>
        </div>

    <?php } ?>

</div>

</body>
</html>