<?php

$conn = mysqli_connect("localhost", "root", "", "dashfreelance");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>