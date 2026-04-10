<?php
include "../config/db.php";
include "../includes/header.php";

$res = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>MyShop</title>

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            background: #f1f3f6;
        }

        /* Navbar */
        .navbar{
            background: linear-gradient(90deg,#0f2027,#203a43,#2c5364);
        }

        /* Product Card */
        .product-card{
            border-radius:15px;
            overflow:hidden;
            transition:0.3s;
            background:#fff;
        }

        .product-card:hover{
            transform: translateY(-8px);
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        .product-img{
            height:200px;
            object-fit:cover;
        }

        .price{
            color:#e63946;
            font-weight:bold;
        }

        .btn-cart{
            border-radius:20px;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <h3 class="mb-4 fw-bold">🔥 Trending Products</h3>

    <div class="row g-4">

    <?php while($row = $res->fetch_assoc()){ ?>

        <div class="col-md-3">
            <div class="product-card shadow-sm">

                <img src="../assets/images/<?php echo $row['image']; ?>" 
                     class="w-100 product-img">

                <div class="p-3 text-center">

                    <h6 class="fw-bold"><?php echo $row['name']; ?></h6>

                    <p class="price">₹<?php echo $row['price']; ?></p>

                    <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-warning btn-cart w-100">
                       <i class="bi bi-cart-plus"></i> Add to Cart
                    </a>

                </div>
            </div>
        </div>

    <?php } ?>

    </div>

</div>

</body>
</html>