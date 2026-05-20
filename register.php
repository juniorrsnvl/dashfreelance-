<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "connect.php";

$message = "";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "INSERT INTO users (name, email, password, role)
            VALUES ('$name', '$email', '$password', '$role')";

    if (mysqli_query($conn, $sql)) {

        header("Location: login.php");
        exit();

    } else {

        $message = "Registration failed";

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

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

        .register-box {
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

        input,
        select {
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

        input:focus,
        select:focus {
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

        .login-link {
            text-align: center;
            margin-top: 20px;
        }

        .login-link a {
            color: #2563EB;
            text-decoration: none;
            font-weight: bold;
        }

    </style>
</head>

<body>

<div class="register-box">

    <h1>Dash<span class="blue">Freelance</span></h1>

    <div class="line"></div>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST" action="register.php">

        <input type="text"
               name="name"
               placeholder="Full Name"
               required>

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="client">Client</option>
            <option value="freelancer">Freelancer</option>
        </select>

        <button type="submit" name="submit">
            Register
        </button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>