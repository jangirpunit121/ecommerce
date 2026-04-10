<?php
include "../config/db.php";
session_start();

// ADMIN CHECK
if($_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$msg = "";

if(isset($_POST['add'])){

    $name = $_POST['name'];
    $price = $_POST['price'];

    $img = time() . "_" . str_replace(" ", "_", $_FILES['image']['name']);

    // absolute path
    $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/ecommerce/assets/images/";

    if(!file_exists($target_dir)){
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . $img;

    if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
        
        $conn->query("INSERT INTO products(name,price,image) 
                      VALUES('$name','$price','$img')");

        $msg = "✅ Product Added Successfully";

    } else {
        $msg = "❌ Upload Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
body{
    margin:0;
    font-family: Arial;
    background:#f1f3f6;
}

/* HEADER */
.header{
    background:#232f3e;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}

.header a{
    color:white;
    text-decoration:none;
    margin-left:15px;
}

/* FORM CARD */
.container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:90vh;
}

.card{
    background:white;
    padding:30px;
    border-radius:10px;
    width:350px;
    box-shadow:0 4px 20px rgba(0,0,0,0.2);
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    background:#ff9900;
    border:none;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#fb641b;
}

.msg{
    text-align:center;
    margin-bottom:10px;
}
</style>

</head>
<body>

<div class="header">
    <h2>Admin Panel</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2>Add Product</h2>

        <div class="msg"><?php echo $msg; ?></div>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="number" name="price" placeholder="Price" required>
            <input type="file" name="image" required>

            <button name="add">Add Product</button>
        </form>
    </div>
</div>

</body>
</html>