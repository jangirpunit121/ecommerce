<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/db.php";
session_start();

$message = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND password=?");
    $stmt->bind_param("ss", $email, $pass);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res && $res->num_rows > 0){
        $user = $res->fetch_assoc();

        $_SESSION['user'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../user/index.php");
        exit;
    } else {
        $message = "❌ Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body {
    background: #f5f7fa;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.card {
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.container-login {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}
.signup-btn {
    margin-top: 15px;
}
.navbar-brand i{
    font-size: 1.5rem;
}
</style>
</head>
<body>

<!-- NAVBAR HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
  <a class="navbar-brand" href="../user/index.php"><i class="bi bi-cart4"></i> MyShop</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="../user/index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link active" href="login.php">Login</a></li>
      <li class="nav-item"><a class="nav-link" href="signup.php">Signup</a></li>
    </ul>
  </div>
</nav>

<!-- LOGIN FORM -->
<div class="container container-login">
    <div class="card col-md-4">
        <h3 class="text-center mb-4">Login</h3>

        <?php if($message): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button name="login" class="btn btn-primary w-100">Login</button>
        </form>

        <!-- Signup Button -->
        <a href="signup.php" class="btn btn-secondary w-100 signup-btn">Signup</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>