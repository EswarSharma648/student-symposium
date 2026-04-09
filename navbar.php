<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<header class="navbar">
    <h1 class="logo">Symposium</h1>

    <nav>
        <a href="/researchsymposium/index.php">Home</a>

        <?php if(isset($_SESSION['user_id'])) { ?>
            <a href="/researchsymposium/dashboard.php">Dashboard</a>
            <a href="/researchsymposium/submit.php">Submit</a>
            <a href="/researchsymposium/logout.php">Logout</a>
        <?php } else { ?>
            <a href="/researchsymposium/login.php">Login</a>
            <a href="/researchsymposium/register.php">Register</a>
        <?php } ?>

        <!-- ALWAYS SHOW ADMIN -->
        <a href="/researchsymposium/admin/login.php">Admin</a>
    </nav>
</header>