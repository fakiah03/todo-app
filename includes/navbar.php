<?php
// includes/navbar.php
$base_path = isset($base_path) ? $base_path : '';
?>
<nav class="navbar">
    <div class="nav-container">
        <a href="<?php echo $base_path; ?>index.php" class="nav-logo">
            <i class="fa-solid fa-check-double"></i> TaskMaster
        </a>
        
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo $base_path; ?>dashboard.php" class="nav-link"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <a href="<?php echo $base_path; ?>profile.php" class="nav-link"><i class="fa-solid fa-user"></i> Profile</a>
                <button id="theme-toggle" class="nav-btn icon-btn" title="Toggle Dark Mode">
                    <i class="fa-solid fa-moon"></i>
                </button>
                <a href="<?php echo $base_path; ?>auth/logout.php" class="nav-btn btn-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            <?php else: ?>
                <button id="theme-toggle" class="nav-btn icon-btn" title="Toggle Dark Mode">
                    <i class="fa-solid fa-moon"></i>
                </button>
                <a href="<?php echo $base_path; ?>auth/login.php" class="nav-btn btn-outline">Login</a>
                <a href="<?php echo $base_path; ?>auth/register.php" class="nav-btn btn-primary">Sign Up</a>
            <?php endif; ?>
        </div>
        
        <!-- Mobile menu toggle -->
        <button class="mobile-menu-btn icon-btn">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</nav>
