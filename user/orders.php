<?php
include "../config/db.php";
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

$user = $_SESSION['user'];

// Fetch user orders (ensure $user is properly quoted)
$orders = $conn->query("SELECT * FROM orders WHERE user_id='$user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Orders</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body {
    background: #f5f7fa;
}
.navbar-brand i{
    font-size: 1.5rem;
}
.order-card {
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.badge-status {
    font-size: 14px;
    padding: 5px 10px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
  <a class="navbar-brand" href="../user/index.php"><i class="bi bi-cart4"></i> MyShop</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
      <li class="nav-item"><a class="nav-link active" href="orders.php">Orders</a></li>
      <li class="nav-item"><a class="nav-link" href="../auth/logout.php">Logout</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4 text-center"><i class="bi bi-bag-check"></i> My Orders</h2>

    <?php if($orders->num_rows == 0): ?>
        <div class="alert alert-info text-center">
            No orders found! <a href="../user/index.php" class="alert-link">Shop now</a>
        </div>
    <?php endif; ?>

    <?php while($order = $orders->fetch_assoc()): ?>

    <div class="card order-card p-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5>Order #<?php echo $order['id']; ?></h5>
                <small class="text-muted"><?php echo date("d M Y, h:i A", strtotime($order['created_at'])); ?></small>
            </div>

            <div>
                <?php
                // Color-coded status
                $status = strtolower($order['status']);
                $badgeClass = "bg-secondary";
                if($status == "pending") $badgeClass = "bg-warning text-dark";
                if($status == "completed") $badgeClass = "bg-success";
                if($status == "cancelled") $badgeClass = "bg-danger";
                ?>
                <span class="badge <?php echo $badgeClass; ?> badge-status"><?php echo ucfirst($order['status']); ?></span>
            </div>
        </div>

        <hr>

        <h6>Items:</h6>
        <ul class="list-group mb-3">
        <?php
        $order_id = $order['id'];
        $items = $conn->query("
            SELECT oi.*, p.name, p.price 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = '$order_id'
        ");

        if($items->num_rows == 0){
            echo "<li class='list-group-item text-danger'>No items found for this order!</li>";
        }

        while($item = $items->fetch_assoc()):
        ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <?php echo $item['name']; ?> 
                    <small class="text-muted">(x<?php echo $item['qty']; ?>)</small>
                </div>
                <div>
                    ₹<?php echo number_format($item['price'] * $item['qty'], 2); ?>
                </div>
            </li>
        <?php endwhile; ?>
        </ul>

        <div class="text-end fw-bold fs-5">
            Total: ₹<?php echo number_format($order['total'], 2); ?>
        </div>
    </div>

    <?php endwhile; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>