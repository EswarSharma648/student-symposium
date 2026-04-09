<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Research Symposium</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "php/navbar.php"; ?>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-content">
        <h1>Research Symposium 2026</h1>
        <p>Showcase your innovation. Present your research. Connect with experts.</p>

        <?php if(!isset($_SESSION['user_id'])) { ?>
            <div class="hero-buttons">
                <a href="register.php" class="btn">Get Started</a>
                <a href="login.php" class="btn secondary">Login</a>
            </div>
        <?php } else { ?>
            <div class="hero-buttons">
                <a href="dashboard.php" class="btn">Go to Dashboard</a>
            </div>
        <?php } ?>
    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <h2>Why Participate?</h2>

    <div class="feature-grid">

        <div class="feature-card">
            <h3>📄 Submit Research</h3>
            <p>Upload and present your innovative ideas.</p>
        </div>

        <div class="feature-card">
            <h3>🎤 Present Work</h3>
            <p>Showcase your research to experts and peers.</p>
        </div>

        <div class="feature-card">
            <h3>🏆 Get Recognition</h3>
            <p>Gain exposure and build your academic profile.</p>
        </div>

    </div>
</section>

</body>
</html>