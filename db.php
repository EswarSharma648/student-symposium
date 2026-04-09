<?php
$conn = new mysqli("localhost", "root", "", "symposium");

if ($conn->connect_error) {
    die("Connection failed");
}
?>