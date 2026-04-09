<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

include "../php/db.php";
$result = $conn->query("SELECT * FROM papers");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
<title>Admin Dashboard</title>
</head>
<body>

<?php include "../php/navbar.php"; ?>

<div class="dashboard-container">
    <h2>Admin Dashboard</h2>

    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Status</th>
            <th>Session</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['session_time'] ?? 'Not Set'; ?></td>
            <td>
                <a class="approve" href="review.php?id=<?php echo $row['id']; ?>&status=Approved">Approve</a>
                <a class="reject" href="review.php?id=<?php echo $row['id']; ?>&status=Rejected">Reject</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>