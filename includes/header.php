<?php session_start(); ?>

<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand text-white fw-bold" href="/ecommerce/user/">🛒 MyShop</a>

    <div class="ms-auto">

    <?php if(!isset($_SESSION['user'])){ ?>

        <a href="/ecommerce/auth/login.php" class="btn btn-light me-2">Login</a>
        <a href="/ecommerce/auth/signup.php" class="btn btn-warning">Signup</a>

    <?php } else { ?>

        <a href="/ecommerce/user/cart.php" class="btn btn-warning me-2">
            <i class="bi bi-cart"></i> Cart
        </a>

        <a href="/ecommerce/user/orders.php" class="btn btn-info me-2">
            <i class="bi bi-bag"></i> Orders
        </a>

        <?php if($_SESSION['role']=='admin'){ ?>
            <a href="/ecommerce/admin/dashboard.php" class="btn btn-danger me-2">
                Admin
            </a>
        <?php } ?>

        <a href="/ecommerce/auth/logout.php" class="btn btn-light">Logout</a>

    <?php } ?>

    </div>
</nav>