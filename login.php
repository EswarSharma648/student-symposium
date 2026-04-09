<?php
session_start();
include "../php/db.php";

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users 
        WHERE email='$email' AND password='$password' AND role='admin'");

    if($result->num_rows > 0){
        $_SESSION['role'] = 'admin';
        header("Location: dashboard.php");
    } else {
        $error = "Invalid Admin Credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
<title>Admin Login</title>
</head>
<body>

<?php include "../php/navbar.php"; ?>

<div class="form-container">
    <h2>Admin Login</h2>

    <?php if($error){ ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <a href="../login.php" class="alt-btn">User Login</a>
</div>

</body>
</html>