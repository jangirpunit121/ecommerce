<?php
include "../config/db.php";
// include "../includes/header.php"; // Removed to avoid double header

session_start();
$user = $_SESSION['user'] ?? null;
if(!$user){
    header("Location: login.php");
    exit;
}

$res = $conn->query("
SELECT products.*, cart.qty FROM cart 
JOIN products ON cart.product_id=products.id 
WHERE cart.user_id='$user'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Cart</title>
<!-- Bootstrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body{
    background: #f8f9fa;
}
.navbar-brand i{
    font-size: 1.5rem;
}
.cart-card{
    transition: 0.3s;
}
.cart-card:hover{
    transform: scale(1.02);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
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
      <li class="nav-item"><a class="nav-link active" href="cart.php">Cart</a></li>
      <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
      <li class="nav-item"><a class="nav-link" href="../auth/logout.php">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- CART CONTENT -->
<div class="container mt-5">
    <h3 class="mb-4 fw-bold"><i class="bi bi-bag-check"></i> Your Cart</h3>

    <?php if($res->num_rows == 0){ ?>
        <div class="alert alert-info">
            Your cart is empty! <a href="../user/index.php" class="alert-link">Shop now</a>
        </div>
    <?php } else { ?>
        <div class="row">
        <?php while($row = $res->fetch_assoc()){ ?>
            <div class="col-md-4 mb-4">
                <div class="card cart-card shadow-sm p-3">
                    <img src="../assets/images/<?php echo $row['image']; ?>" class="card-img-top" style="height:200px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['name']; ?></h5>
                        <p class="card-text text-danger fw-bold">₹<?php echo $row['price']; ?> x <?php echo $row['qty']; ?></p>
                        <a href="remove_cart.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger w-100">Remove</a>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>

        <a href="checkout.php" class="btn btn-success btn-lg w-100">Proceed to Checkout</a>
    <?php } ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>