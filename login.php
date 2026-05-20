<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "connect.php";

$message = "";

if (isset($_POST['submit'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['name'] = $row['name'];

        header("Location: view_gigs.php");
        exit();

    } else {

        $message = "Invalid email or password";

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at center, #111 0%, #000 70%);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .login-box {
            width: 420px;
            background-color: #111;
            border: 1px solid #333;
            border-radius: 24px;
            padding: 45px;
            box-shadow: 0 0 35px rgba(37, 99, 235, 0.15);
        }

        h1 {
            text-align: center;
            font-size: 42px;
            margin-bottom: 10px;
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

        input {
            width: 100%;
            padding: 16px;
            margin-bottom: 18px;
            border-radius: 12px;
            border: 1px solid #444;
            background-color: #0b0b0b;
            color: white;
            font-size: 16px;
            outline: none;
        }

        input:focus {
            border-color: #2563EB;
            box-shadow: 0 0 10px rgba(37, 99, 235, 0.4);
        }

        button {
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

        button:hover {
            background-color: #2563EB;
            color: white;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            color: #2563EB;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-link a {
            color: #2563EB;
            text-decoration: none;
            font-weight: bold;
        }

    </style>
</head>

<body>

<div class="login-box">

    <h1>Dash<span class="blue">Freelance</span></h1>

    <div class="line"></div>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST" action="login.php">

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit" name="submit">
            Login
        </button>

    </form>

    <div class="register-link">
        Don’t have an account?
        <a href="register.php">Register</a>
    </div>

</div>

</body>
</html>