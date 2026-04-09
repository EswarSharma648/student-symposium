<?php
include "../php/db.php";

$id = $_GET['id'];
$status = $_GET['status'];

$conn->query("UPDATE papers SET status='$status' WHERE id=$id");

header("Location: dashboard.php");
?>