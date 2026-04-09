<?php
include "../php/db.php";

if(isset($_POST['set'])){
    $id=$_POST['id'];
    $time=$_POST['time'];

    $conn->query("UPDATE papers SET session_time='$time' WHERE id=$id");
}
?>

<form method="POST">
<input type="number" name="id" placeholder="Paper ID">
<input type="text" name="time" placeholder="Session Time">
<button name="set">Schedule</button>
</form>