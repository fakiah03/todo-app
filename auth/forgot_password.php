<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit;
}
require_once '../config/database.php';
$msg = '';
$msgType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $msg = "Please enter your email.";
        $msgType = "error";
    } else {
        // In a real app, generate a reset token, store in DB, and send an email.
        // For this demo, we'll just show a success message simulating that.
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        // Always show success to prevent email enumeration
        $msg = "If that email exists, a password reset link has been sent. (Simulated for Demo)";
        $msgType = "success";
    }
}

$base_path = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<main class="container auth-container">
    <div class="glass-card auth-card">
        <div class="auth-header">
            <h1 class="auth-title">Forgot Password</h1>
            <p class="auth-subtitle">Enter your email to reset your password</p>
        </div>
        
        <?php if ($msg): ?>
            <div class="<?php echo $msgType === 'error' ? 'error-msg' : 'success-msg'; ?>" style="<?php echo $msgType === 'success' ? 'background: rgba(16,185,129,0.1); color: var(--success); padding: 0.75rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-size: 0.9rem;' : ''; ?>">
                <i class="fa-solid <?php echo $msgType === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check'; ?>"></i> 
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="forgot_password.php">
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                Send Reset Link
            </button>
        </form>
        
        <div class="auth-footer">
            Remembered your password? <a href="login.php">Log in</a>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
