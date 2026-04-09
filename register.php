<?php include "php/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "php/navbar.php"; ?>

<div class="form-container">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="name" required placeholder="Full Name">
        <input type="email" name="email" required placeholder="Email">
        <input type="password" name="password" required placeholder="Password">
        <button name="register">Register</button>
    </form>

    <?php
    if(isset($_POST['register'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $password=$_POST['password'];

        $conn->query("INSERT INTO users(name,email,password) VALUES('$name','$email','$password')");
        echo "<p style='color:green;'>Registered Successfully!</p>";
    }
    ?>

    <p class="switch-text">Already have an account?</p>
    <a href="login.php" class="alt-btn">Login Here</a>
</div>

</body>
</html>