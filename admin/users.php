<?php
session_start();
include "../config/db.php";

// Admin check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Delete user
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: manage_users.php");
    exit;
}

// Fetch all users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<style>
body{ margin:0; font-family: Arial, sans-serif; background:#f1f3f6; }
.header{ background:#232f3e; color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;}
.header a{ color:white; text-decoration:none; margin-left:15px; font-weight:bold;}
.header h2{ margin:0; }

/* Table */
table{ width:95%; margin:20px auto; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.1);}
th, td{ padding:12px; border-bottom:1px solid #ddd; text-align:center;}
th{ background:#232f3e; color:white;}
a.button{
    text-decoration:none; padding:5px 10px; background:#232f3e; color:white; border-radius:5px; margin:2px;
}
a.delete{ background:red; }
</style>
</head>
<body>

<div class="header">
    <h2>Manage Users</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Actions</th>
</tr>

<?php while($row = $users->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['role']; ?></td>
<td>
    <a class="button" href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a>
    <a class="button delete" href="manage_users.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>