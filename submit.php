<?php
session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$uploaded = false;

if(isset($_POST['upload'])){
    $title = $_POST['title'];
    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    if(!is_dir("uploads")){
        mkdir("uploads");
    }

    move_uploaded_file($tmp, "uploads/".$file);

    $user_id = $_SESSION['user_id'];

    $conn->query("INSERT INTO papers(user_id,title,file,status) 
                  VALUES('$user_id','$title','$file','Pending')");

    $uploaded = true;
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "php/navbar.php"; ?>

<div class="form-container">

<?php if(!$uploaded){ ?>

    <h2>Submit Paper</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" required placeholder="Paper Title">
        <input type="file" name="file" required>
        <button name="upload">Upload</button>
    </form>

<?php } else { ?>

    <div class="success-box">
        <h3>✅ Uploaded Successfully</h3>
        <a href="dashboard.php" class="btn">Go to Dashboard</a>
    </div>

<?php } ?>

</div>

</body>
</html>