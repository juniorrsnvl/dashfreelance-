<?php

session_start();

if (!isset($_SESSION['user_id'])) {

echo "Please login first";
exit();
}

echo "Welcome! You are logged in.";

?>

<H2> User Dashboard </h2>

<p> Welcome to your dashboard, you can view your projects. <p>
