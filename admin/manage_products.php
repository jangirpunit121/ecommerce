<?php
session_start();
include "../config/db.php";

// Admin check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Delete product
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    // Get image to delete from server
    $res = $conn->query("SELECT image FROM products WHERE id=$id");
    if($res->num_rows > 0){
        $img = $res->fetch_assoc()['image'];
        if(file_exists("../assets/images/$img")){
            unlink("../assets/images/$img");
        }
    }
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: manage_products.php");
    exit;
}

// Fetch products
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Products</title>
<style>
body{ margin:0; font-family: Arial, sans-serif; background:#f1f3f6; }
.header{ background:#232f3e; color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;}
.header a{ color:white; text-decoration:none; margin-left:15px; font-weight:bold;}
.header h2{ margin:0; }

/* Table */
table{ width:95%; margin:20px auto; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.1);}
th, td{ padding:12px; border-bottom:1px solid #ddd; text-align:center;}
th{ background:#232f3e; color:white;}
button, a.button{ padding:5px 10px; background:#232f3e; color:white; border:none; border-radius:5px; cursor:pointer; text-decoration:none; }
img{ width:60px; height:60px; object-fit:cover; border-radius:5px; }
</style>
</head>
<body>

<div class="header">
    <h2>Manage Products</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_product.php" class="button">Add Product</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Image</th>
<th>Actions</th>
</tr>

<?php while($row = $products->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td>
<?php if($row['image'] && file_exists("../assets/images/".$row['image'])){ ?>
<img src="../assets/images/<?php echo $row['image']; ?>" alt="Product">
<?php } ?>
</td>
<td>
<a href="edit_product.php?id=<?php echo $row['id']; ?>" class="button">Edit</a>
<a href="manage_products.php?delete=<?php echo $row['id']; ?>" class="button" onclick="return confirm('Are you sure to delete this product?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>