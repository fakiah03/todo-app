<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

require_once 'config/database.php';
$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    
    if (isset($_POST['update_profile'])) {
        if (!empty($fullname)) {
            $stmt = $pdo->prepare("UPDATE users SET fullname = ? WHERE id = ?");
            if ($stmt->execute([$fullname, $user_id])) {
                $_SESSION['user_name'] = $fullname;
                $success = "Profile updated successfully.";
            } else {
                $error = "Failed to update profile.";
            }
        }
    } elseif (isset($_POST['change_password'])) {
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];
        
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if (!password_verify($current, $user['password'])) {
            $error = "Current password is incorrect.";
        } elseif ($new !== $confirm) {
            $error = "New passwords do not match.";
        } elseif (strlen($new) < 6) {
            $error = "New password must be at least 6 characters long.";
        } else {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed, $user_id])) {
                $success = "Password changed successfully.";
            }
        }
    }
}

// Get user data
$stmt = $pdo->prepare("SELECT fullname, email, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$base_path = '';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="container" style="padding-top: 2rem; max-width: 800px;">
    <h1 class="dashboard-title" style="margin-bottom: 2rem;">Your Profile</h1>
    
    <?php if ($success): ?>
        <div class="toast success show" style="position: relative; transform: none; right: 0; bottom: 0; margin-bottom: 2rem; width: 100%;">
            <i class="fa-solid fa-check-circle"></i> <span><?php echo htmlspecialchars($success); ?></span>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="toast error show" style="position: relative; transform: none; right: 0; bottom: 0; margin-bottom: 2rem; width: 100%;">
            <i class="fa-solid fa-circle-exclamation"></i> <span><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>
    
    <div style="display: grid; gap: 2rem; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
        
        <!-- Profile Info Form -->
        <div class="glass-card">
            <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem;"><i class="fa-solid fa-user-pen" style="color: var(--primary);"></i> Personal Information</h2>
            
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label class="form-label" style="color: var(--text-muted)">Member Since</label>
                <div style="font-weight: 500;"><i class="fa-regular fa-calendar"></i> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></div>
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label class="form-label" style="color: var(--text-muted)">Email Address</label>
                <div style="font-weight: 500; color: var(--text-muted);"><i class="fa-solid fa-lock" style="font-size: 0.8rem;"></i> <?php echo htmlspecialchars($user['email']); ?></div>
            </div>
            
            <form method="POST">
                <input type="hidden" name="update_profile" value="1">
                <div class="form-group">
                    <label class="form-label" for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
        
        <!-- Change Password Form -->
        <div class="glass-card">
            <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem;"><i class="fa-solid fa-key" style="color: var(--primary);"></i> Change Password</h2>
            
            <form method="POST">
                <input type="hidden" name="change_password" value="1">
                
                <div class="form-group">
                    <label class="form-label" for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="6">
                </div>
                
                <button type="submit" class="btn btn-primary">Change Password</button>
            </form>
        </div>
        
    </div>
</main>

<?php include 'includes/footer.php'; ?>
