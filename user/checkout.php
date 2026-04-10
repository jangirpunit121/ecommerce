<?php
include "../config/db.php";
include "../includes/header.php";

$user = $_SESSION['user'];

// get cart items with product price
$res = $conn->query("
SELECT products.id AS product_id, products.price, cart.qty 
FROM cart 
JOIN products ON cart.product_id = products.id 
WHERE cart.user_id = '$user'
");

$total = 0;
$items = [];

// collect cart items
while($row = $res->fetch_assoc()){
    $items[] = $row;
    $total += $row['price'] * $row['qty'];
}

// if cart empty
if(count($items) == 0){
    echo "
    <div class='container mt-5 text-center'>
        <h3>Your cart is empty 🛒</h3>
        <a href='../index.php' class='btn btn-primary mt-3'>Shop Now</a>
    </div>";
    exit;
}

// insert order
$conn->query("
INSERT INTO orders(user_id,total,status) 
VALUES('$user','$total','Placed')
");

$order_id = $conn->insert_id;

// insert order items
foreach($items as $item){
    $product_id = $item['product_id'];
    $qty = $item['qty'];
    $price = $item['price'];

    $conn->query("
    INSERT INTO order_items(order_id,product_id,qty,price)
    VALUES('$order_id','$product_id','$qty','$price')
    ");
}

// clear cart
$conn->query("DELETE FROM cart WHERE user_id='$user'");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Placed</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #f4f6f9;
        }

        .card-box{
            max-width: 520px;
            margin: 100px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .icon{
            font-size: 75px;
            color: #28a745;
        }

        .btn-custom{
            margin: 10px 5px;
            padding: 10px 20px;
            border-radius: 8px;
        }

        .text-muted{
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="card-box">

    <div class="icon">✔</div>

    <h2 class="mt-3">Order Placed Successfully!</h2>

    <p class="text-muted">
        Your order ID is <b>#<?php echo $order_id; ?></b><br>
        Total Amount: ₹<?php echo $total; ?>
    </p>

    <a href="index.php" class="btn btn-success btn-custom">Continue Shopping</a>
    <a href="orders.php" class="btn btn-outline-primary btn-custom">View Orders</a>

</div>

</body>
</html>