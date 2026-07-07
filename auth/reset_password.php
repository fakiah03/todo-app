<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit;
}
$base_path = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<main class="container auth-container">
    <div class="glass-card auth-card">
        <div class="auth-header">
            <h1 class="auth-title">Reset Password</h1>
            <p class="auth-subtitle">Reset functionality simulation</p>
        </div>
        
        <div class="empty-state" style="padding: 2rem 0;">
            <i class="fa-solid fa-envelope-open-text"></i>
            <h3 style="margin-top: 1rem; margin-bottom: 0.5rem;">Simulated Flow</h3>
            <p style="font-size: 0.9rem; color: var(--text-muted);">In a production application, you would click a link in your email containing a secure token (e.g., <code>reset_password.php?token=xyz</code>), which would then allow you to set a new password here.</p>
        </div>
        
        <div class="auth-footer">
            <a href="login.php" class="btn btn-outline btn-block">Back to Login</a>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
