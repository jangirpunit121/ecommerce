<?php
// Start session and include DB
session_start();
include "../config/db.php";

// Admin check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Fetch counts
$product_count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$user_count = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$order_count = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];

// Fetch recent 5 orders
$orders = $conn->query("
    SELECT o.id, u.email, o.status
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body{ margin:0; font-family: Arial, sans-serif; background:#f1f3f6; }
/* Header */
.header{ background:#232f3e; color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;}
.header a{ color:white; text-decoration:none; margin-left:15px; font-weight:bold;}
.header h2{ margin:0; }

/* Dashboard Cards */
.dashboard{ display:flex; justify-content:space-around; margin:20px; flex-wrap:wrap;}
.card{ background:white; padding:20px; border-radius:10px; width:200px; text-align:center; box-shadow:0 4px 20px rgba(0,0,0,0.2); margin:10px;}
.card h2{ margin:10px 0; }

/* Table */
table{ width:95%; margin:20px auto; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.1);}
th, td{ padding:12px; border-bottom:1px solid #ddd; text-align:center;}
th{ background:#232f3e; color:white;}
</style>
</head>
<body>

<div class="header">
    <h2>Admin Dashboard</h2>
    <div>
        <a href="add_product.php">Add Product</a>
        <a href="manage_products.php">Manage Products</a>
        <a href="users.php">Users</a>
        <a href="orders.php">Orders</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="dashboard">
    <div class="card">
        <h2>Products</h2>
        <p><?php echo $product_count; ?></p>
    </div>
    <div class="card">
        <h2>Users</h2>
        <p><?php echo $user_count; ?></p>
    </div>
    <div class="card">
        <h2>Orders</h2>
        <p><?php echo $order_count; ?></p>
    </div>
</div>

<h2 style="text-align:center;">Recent Orders</h2>
<table>
<tr>
<th>ID</th>
<th>User Email</th>
<th>Total Amount</th>
<th>Status</th>
</tr>
<?php while($row = $orders->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['total_amount']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>
</table>

</body>
</html>