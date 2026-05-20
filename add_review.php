<?php

session_start();

include "connect.php";

if (!isset($_SESSION['user_id'])) {
    echo "Please login first";
    exit();
}

if (!isset($_GET['order_id'])) {

    die("Invalid order");

}

$order_id = $_GET['order_id'];

$check_order = "SELECT * FROM orders 
                WHERE order_id = '$order_id'";

$order_result = mysqli_query($conn, $check_order);

if (mysqli_num_rows($order_result) == 0) {

    die("Order not found");

}

$message = "";

if (isset($_POST['submit'])) {

    $rating = $_POST['rating'];

    $comment = $_POST['comment'];

    $sql = "INSERT INTO reviews (order_id, rating, comment)
            VALUES ('$order_id', '$rating', '$comment')";

    if (mysqli_query($conn, $sql)) {

        $message = "Review submitted successfully";

    } else {

        $message = "Error submitting review";

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Review</title>

    <style>

        * {
            box-sizing: border-box;
        }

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

        .review-box {
            width: 500px;
            background-color: #111;
            border: 1px solid #333;
            border-radius: 24px;
            padding: 45px;
            box-shadow: 0 0 35px rgba(37, 99, 235, 0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
            font-size: 38px;
        }

        .blue {
            color: #2563EB;
        }

        .line {
            width: 90px;
            height: 4px;
            background-color: #2563EB;
            margin: 15px auto 35px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 16px;
            margin-bottom: 20px;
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

        input:focus, textarea:focus {
            border-color: #2563EB;
            box-shadow: 0 0 10px rgba(37, 99, 235, 0.4);
        }

        .submit-btn {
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

        .submit-btn:hover {
            background-color: #2563EB;
            color: white;
        }

        .message {
            text-align: center;
            color: #2563EB;
            margin-bottom: 20px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #2563EB;
            text-decoration: none;
            font-weight: bold;
        }

    </style>

</head>

<body>

    <div class="review-box">

        <h2>
            Leave a <span class="blue">Review</span>
        </h2>

        <div class="line"></div>

        <?php if ($message != "") { ?>

            <p class="message">
                <?php echo $message; ?>
            </p>

        <?php } ?>

        <form method="POST">

            <input type="number"
                   name="rating"
                   min="1"
                   max="5"
                   placeholder="Rating (1-5)"
                   required>

            <textarea name="comment"
                      placeholder="Write your review..."
                      required></textarea>

            <button type="submit"
                    name="submit"
                    class="submit-btn">

                Submit Review

            </button>

        </form>

        <a href="my_orders.php" class="back-link">
            Back to Orders
        </a>

    </div>

</body>

</html>