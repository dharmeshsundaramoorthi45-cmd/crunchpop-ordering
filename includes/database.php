<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "crunchpop_order_list"; // <--- Make sure this matches the exact DB name in phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>