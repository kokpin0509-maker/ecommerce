<?php
// forgot_password.php
session_start();
include('db.php');  // include database connection

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username        = trim($_POST['username']);
    $newPassword     = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);

    if (!empty($username) && !empty($newPassword) && !empty($confirmPassword)) {

        if ($newPassword !== $confirmPassword) {
            $message = "<div class='alert-message alert-warning'>
                           <i class='bi bi-exclamation-circle-fill'></i> Passwords do not match.
                        </div>";
        } else {
            // Check if username exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Hash the new password
                $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

                // Update password
                $update = $conn->prepare("UPDATE users SET password = :password WHERE username = :username");
                $update->bindParam(':password', $hashed);
                $update->bindParam(':username', $username);
                if ($update->execute()) {
                    $message = "<div class='alert-message alert-success'>
                                   <i class='bi bi-check-circle-fill'></i> Password reset successfully! 
                                   <a href='login.php' class='alert-link'>Login Now</a>
                                </div>";
                } else {
                    $message = "<div class='alert-message alert-danger'>
                                   <i class='bi bi-exclamation-triangle-fill'></i> Error updating password.
                                </div>";
                }
            } else {
                $message = "<div class='alert-message alert-danger'>
                               <i class='bi bi-person-x-fill'></i> Username not found.
                            </div>";
            }
        }

    } else {
        $message = "<div class='alert-message alert-warning'>
                       <i class='bi bi-info-circle-fill'></i> Please fill in all fields.
                    </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --body-bg: #0f172a;
    --card-bg: #1e293b;
    --text-primary: #f1f5f9;
    --text-secondary: #94a3b8;
    --input-bg: #334155;
    --input-border: #475569;
    --btn-reset-bg: #f59e0b;
    --btn-reset-hover: #d97706;
    --btn-back-bg: #06b6d4;
    --btn-back-hover: #0891b2;
    --success-bg: #10b981;
    --error-bg: #ef4444;
    --warning-bg: #f59e0b;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    transition: none !important;
}

body {
    min-height: 100vh;
    font-family: 'Outfit', sans-serif;
    background: var(--body-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.card-custom {
    background: var(--card-bg);
    border: 1px solid var(--input-border);
    border-radius: 24px;
    padding: 48px 40px;
    width: 100%;
    max-width: 480px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
}

h4 {
    color: var(--text-primary);
    font-weight: 700;
    font-size: 32px;
    text-align: center;
    margin-bottom: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

h4 i {
    color: var(--btn-reset-bg);
    font-size: 36px;
}

.form-label {
    color: var(--text-primary);
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-label i {
    color: var(--btn-reset-bg);
    font-size: 18px;
}

.form-control {
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    border-radius: 20px;
    padding: 16px 20px;
    font-size: 16px;
    color: var(--text-primary);
    width: 100%;
    font-weight: 500;
}

.form-control::placeholder {
    color: var(--text-secondary);
    opacity: 0.8;
}

.form-control:focus {
    outline: none;
    border-color: var(--btn-reset-bg);
    background: var(--input-bg);
    color: var(--text-primary);
}

.input-group {
    display: flex;
    align-items: center;
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    border-radius: 20px;
    position: relative;
}

.input-group:focus-within {
    border-color: var(--btn-reset-bg);
}

.input-group-text {
    background: transparent;
    border: none;
    color: var(--text-secondary);
    padding: 0 16px;
    z-index: 1;
}

.input-group .form-control {
    background: transparent;
    border: none;
    padding: 16px 12px;
    flex: 1;
    position: relative;
    z-index: 1;
}

.input-group .form-control:focus {
    box-shadow: none;
    border: none;
    outline: none;
}

.password-toggle {
    background: transparent;
    border: none;
    color: var(--text-secondary);
    padding: 0 20px;
    cursor: pointer;
    z-index: 2;
    flex-shrink: 0;
    font-size: 22px;
}

.password-toggle:hover {
    color: var(--btn-reset-bg);
}

.btn-custom {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 16px 0;
    border: none;
    border-radius: 20px;
    font-weight: 600;
    font-size: 17px;
    color: white;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.btn-reset {
    background: var(--btn-reset-bg);
}

.btn-reset::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: repeating-linear-gradient(
        -45deg,
        transparent,
        transparent 10px,
        rgba(255,255,255,0.08) 10px,
        rgba(255,255,255,0.08) 20px
    );
    z-index: 0;
}

.btn-reset i, .btn-reset span {
    position: relative;
    z-index: 1;
}

.btn-reset:hover {
    background: var(--btn-reset-hover);
}

.btn-back {
    background: var(--btn-back-bg);
}

.btn-back::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 15px 15px;
    z-index: 0;
}

.btn-back i, .btn-back span {
    position: relative;
    z-index: 1;
}

.btn-back:hover {
    background: var(--btn-back-hover);
}

.alert-message {
    position: fixed;
    top: 24px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1000;
    padding: 18px 24px;
    border-radius: 20px;
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    max-width: 480px;
    width: calc(100% - 40px);
}

.alert-message i {
    font-size: 22px;
}

.alert-success {
    background: var(--success-bg);
}

.alert-danger {
    background: var(--error-bg);
}

.alert-warning {
    background: var(--warning-bg);
}

.alert-link {
    color: white;
    text-decoration: underline;
    font-weight: 700;
    margin-left: 4px;
}

.mb-3 {
    margin-bottom: 20px;
}

.mb-4 {
    margin-bottom: 24px;
}

.d-grid {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
</style>
</head>
<body>

<?php if (!empty($message)): ?>
    <?php echo $message; ?>
<?php endif; ?>

<div class="card-custom">
    <form method="POST" action="forgot_password.php">
        <h4><i class="bi bi-shield-lock-fill"></i>Reset Password</h4>

        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-person-fill"></i>
                <span>Username</span>
            </label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-lock-fill"></i>
                <span>New Password</span>
            </label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Enter new password" required>
                <span class="password-toggle" onclick="togglePassword('new_password', this)">
                    <i class="bi bi-eye"></i>
                </span>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-lock-fill"></i>
                <span>Confirm Password</span>
            </label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm new password" required>
                <span class="password-toggle" onclick="togglePassword('confirm_password', this)">
                    <i class="bi bi-eye"></i>
                </span>
            </div>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn-custom btn-reset">
                <i class="bi bi-arrow-repeat"></i>
                <span>Reset Password</span>
            </button>

            <button type="button" class="btn-custom btn-back" onclick="location.href='login.php'">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Back to Login</span>
            </button>
        </div>
    </form>
</div>

<script>
// Auto-hide messages after 4 seconds
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(function () {
        document.querySelectorAll('.alert-message').forEach(function(el) {
            el.remove();
        });
    }, 4000);
});

// Toggle password visibility
function togglePassword(inputId, element) {
    const input = document.getElementById(inputId);
    const icon = element.querySelector('i');
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = "password";
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>
</body>
</html>