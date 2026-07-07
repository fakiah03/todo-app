<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
$base_path = '';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<html>
    <head>
    <title>TaskMaster - Organize Your Life</title>
    <meta name="description" content="TaskMaster is a premium productivity web application designed to help you organize your life seamlessly. Beautiful, fast, and simple.">
    <meta name="keywords" content="TaskMaster, productivity, task management, organization, web application">
    <meta name="author" content="Your Name">
    
    <style>
        /* Hero Section Styles */
        .hero-section {
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            min-height: calc(100vh - 140px); 
            text-align: center; 
            padding-top: 4rem;
        }

        .hero-title {
            font-size: 3.5rem; 
            margin-bottom: 1.5rem; 
            color: var(--primary); 
            font-weight: 800; 
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.25rem; 
            color: var(--text-muted); 
            max-width: 600px; 
            margin-bottom: 3rem; 
            line-height: 1.8;
        }

        /* Button Styles */
        .hero-buttons {
            display: flex; 
            gap: 1rem; 
            flex-wrap: wrap; 
            justify-content: center;
        }

        .btn-large {
            font-size: 1.1rem; 
            padding: 1rem 2rem;
        }

        /* Features Section Styles */
        .features-wrapper {
            margin-top: 5rem; 
            width: 100%; 
            max-width: 900px;
        }

        .features-card {
            border-radius: var(--radius-md); 
            background: var(--surface); 
            padding: 2rem; 
            border: 1px solid var(--border); 
            box-shadow: var(--shadow-sm);
        }

        .features-grid {
            display: flex; 
            justify-content: center; 
            gap: 2rem; 
            flex-wrap: wrap; 
            text-align: left;
        }

        .feature-item {
            flex: 1; 
            min-width: 200px;
        }

        .feature-icon {
            font-size: 2rem; 
            color: var(--primary); 
            margin-bottom: 1rem;
        }

        .feature-title {
            margin-bottom: 0.5rem;
        }

        .feature-desc {
            color: var(--text-muted); 
            font-size: 0.9rem;
        }
    </style>
    
    </head>
    <body>
    <main class="container hero-section">
        <h1 class="hero-title">Master Your Day</h1>
        <p class="hero-subtitle">TaskMaster is a premium productivity web application designed to help you organize your life seamlessly. Beautiful, fast, and simple.</p>
    
        <div class="hero-buttons">
            <a href="auth/register.php" class="btn btn-primary btn-large">Get Started for Free</a>
            <a href="auth/login.php" class="btn btn-outline btn-large">Log In</a>
        </div>
    
        <div class="glass-card features-wrapper">
            <div class="features-card">
                <div class="features-grid">
                    <div class="feature-item">
                        <i class="fa-solid fa-bolt feature-icon"></i>
                        <h3 class="feature-title">Lightning Fast</h3>
                        <p class="feature-desc">Built with Vanilla JavaScript and Fetch API for instant, reload-free updates.</p>
                    </div>
                    <div class="feature-item">
                        <i class="fa-solid fa-moon feature-icon"></i>
                        <h3 class="feature-title">Dark Mode</h3>
                        <p class="feature-desc">Easy on the eyes. Toggle beautiful dark mode seamlessly across the app.</p>
                    </div>
                    <div class="feature-item">
                        <i class="fa-solid fa-layer-group feature-icon"></i>
                        <h3 class="feature-title">Glassmorphism</h3>
                        <p class="feature-desc">Enjoy a modern, premium UI with soft shadows and translucent layers.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    </body>


</html>