<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/db.php";
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

$user = $_SESSION['user'];
$product = $_GET['id'];

// Check already exists
$check = $conn->query("SELECT * FROM cart WHERE user_id='$user' AND product_id='$product'");

if($check->num_rows > 0){
    $conn->query("UPDATE cart SET qty = qty + 1 WHERE user_id='$user' AND product_id='$product'");
} else {
    $conn->query("INSERT INTO cart(user_id,product_id,qty) VALUES('$user','$product',1)");
}

header("Location: cart.php");
exit;
?>