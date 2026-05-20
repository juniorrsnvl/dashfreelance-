<?php

session_start();
include "connect.php";

$message = "";

if (!isset($_SESSION['user_id'])) {
    echo "Please login first";
    exit();
}

if (isset($_POST['submit'])) {

    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $sql = "INSERT INTO gigs (freelancer_id, title, description, price)
            VALUES ('$user_id', '$title', '$description', '$price')";

    if (mysqli_query($conn, $sql)) {
        $message = "Gig posted successfully";
    } else {
        $message = "Error posting gig: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Post Gig - DashFreelance</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at center, #111 0%, #000 65%);
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .gig-box {
            width: 500px;
            background: #111;
            border: 1px solid #333;
            border-radius: 24px;
            padding: 45px 50px;
            box-shadow: 0 0 35px rgba(37, 99, 235, 0.15);
            text-align: center;
        }

        .logo {
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .logo span {
            color: #2563EB;
        }

        .line {
            width: 90px;
            height: 4px;
            background-color: #2563EB;
            margin: 0 auto 30px auto;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 15px 18px;
            margin-bottom: 18px;
            border-radius: 12px;
            border: 1px solid #444;
            background-color: #0b0b0b;
            color: white;
            font-size: 16px;
            outline: none;
        }

        textarea {
            height: 120px;
            resize: none;
        }

        input::placeholder, textarea::placeholder {
            color: #aaa;
        }

        input:focus, textarea:focus {
            border-color: #2563EB;
            box-shadow: 0 0 10px rgba(37, 99, 235, 0.4);
        }

        .post-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 14px;
            background-color: white;
            color: black;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .post-btn:hover {
            background-color: #2563EB;
            color: white;
        }

        .message {
            color: #2563EB;
            margin-bottom: 15px;
        }

        .back-link {
            display: block;
            margin-top: 25px;
            color: #2563EB;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .gig-box {
                width: 90%;
                padding: 35px 25px;
            }

            .logo {
                font-size: 34px;
            }
        }
    </style>
</head>

<body>

    <div class="gig-box">

        <div class="logo">
            Post<span>Gig</span>
        </div>

        <div class="line"></div>

        <?php if ($message != "") { ?>
            <p class="message"><?php echo $message; ?></p>
        <?php } ?>

        <form method="POST">

            <input type="text" name="title" placeholder="Gig Title" required>

            <textarea name="description" placeholder="Gig Description" required></textarea>

            <input type="number" name="price" placeholder="Price" required>

            <button type="submit" name="submit" class="post-btn">
                Post Gig
            </button>

        </form>

        <a href="view_gigs.php" class="back-link">View Available Gigs</a>

    </div>

</body>
</html>