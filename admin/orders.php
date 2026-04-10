<?php
session_start();
include "../config/db.php";

// Admin check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Update order status
if(isset($_POST['update'])){
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");
    header("Location: orders.php");
    exit;
}

// Fetch all orders with user info
$orders = $conn->query("SELECT o.id, u.name, u.email,  o.status 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id
                        ORDER BY o.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Orders</title>
<style>
body{ margin:0; font-family: Arial, sans-serif; background:#f1f3f6; }
.header{ background:#232f3e; color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;}
.header a{ color:white; text-decoration:none; margin-left:15px; font-weight:bold;}
.header h2{ margin:0; }

/* Table */
table{ width:95%; margin:20px auto; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.1);}
th, td{ padding:12px; border-bottom:1px solid #ddd; text-align:center;}
th{ background:#232f3e; color:white;}
button{ padding:5px 10px; background:#232f3e; color:white; border:none; border-radius:5px; cursor:pointer; }
select{ padding:5px; border-radius:5px; }
</style>
</head>
<body>

<div class="header">
    <h2>Manage Orders</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<table>
<tr>
<th>ID</th>
<th>User Name</th>
<th>Email</th>
<th>Total Amount</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row = $orders->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td>₹<?php echo $row['total_amount']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
    <form method="POST" style="display:flex; justify-content:center; gap:5px;">
        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
        <select name="status">
            <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
            <option value="Processing" <?php if($row['status']=='Processing') echo 'selected'; ?>>Processing</option>
            <option value="Completed" <?php if($row['status']=='Completed') echo 'selected'; ?>>Completed</option>
            <option value="Cancelled" <?php if($row['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
        </select>
        <button type="submit" name="update">Update</button>
    </form>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>