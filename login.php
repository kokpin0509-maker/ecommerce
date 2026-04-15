<?php
session_start();
include('db.php'); // PDO connection

$login_success = false;
$redirect_page = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        $login_success        = true;
        $redirect_page = ($user['role'] === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php';
    } else {
        $error_msg = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --body-bg: #0f172a;
    --card-bg: #ffffff;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --input-bg: #f8fafc;
    --input-border: #e2e8f0;
    --input-focus: #3b82f6;
    --btn-login-bg: #3b82f6;
    --btn-login-hover: #2563eb;
    --btn-register-bg: #10b981;
    --btn-register-hover: #059669;
    --btn-forgot-bg: #f59e0b;
    --btn-forgot-hover: #d97706;
    --success-bg: #10b981;
    --error-bg: #ef4444;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    font-family: 'Inter', sans-serif;
    background: var(--body-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

.card-custom {
    background: var(--card-bg);
    border-radius: 0;
    padding: 48px 40px;
    width: 100%;
    max-width: 100%;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: none;
}

.form-container {
    width: 100%;
    max-width: 420px;
}

h2 {
    color: var(--text-primary);
    font-weight: 700;
    font-size: 32px;
    text-align: center;
    margin-bottom: 40px;
    letter-spacing: -0.5px;
}

.form-label {
    color: var(--text-primary);
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 8px;
    display: block;
}

.form-control {
    background: var(--input-bg);
    border: 2px solid var(--input-border);
    border-radius: 12px;
    padding: 14px 18px;
    font-size: 15px;
    color: var(--text-primary);
    width: 100%;
}

.form-control:focus {
    outline: none;
    border-color: var(--input-focus);
    background: #ffffff;
    box-shadow: none;
}

.password-wrapper {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 18px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: var(--text-secondary);
    font-size: 20px;
}

.toggle-password:hover {
    color: var(--text-primary);
}

.btn-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 14px 24px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    color: white;
    cursor: pointer;
}

.btn-login {
    background: var(--btn-login-bg);
}

.btn-login:hover {
    background: var(--btn-login-hover);
}

.btn-register {
    background: var(--btn-register-bg);
}

.btn-register:hover {
    background: var(--btn-register-hover);
}

.btn-forgot {
    background: var(--btn-forgot-bg);
}

.btn-forgot:hover {
    background: var(--btn-forgot-hover);
}

.btn-custom i {
    font-size: 18px;
}

.alert-message {
    position: fixed;
    top: 24px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1000;
    padding: 16px 28px;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    font-size: 15px;
}

.alert-success {
    background: var(--success-bg);
}

.alert-danger {
    background: var(--error-bg);
}

.alert-message i {
    font-size: 20px;
}

.mb-3 {
    margin-bottom: 24px;
}

.mb-4 {
    margin-bottom: 32px;
}

.d-grid {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.text-center {
    text-align: center;
}

@media (max-width: 576px) {
    .card-custom {
        padding: 32px 24px;
    }
    
    h2 {
        font-size: 28px;
        margin-bottom: 32px;
    }
    
    .btn-custom {
        padding: 12px 20px;
        font-size: 15px;
    }
}
</style>
</head>
<body>

<?php if (isset($error_msg)): ?>
<div class="alert-message alert-danger">
    <i class="bi bi-exclamation-circle-fill"></i>
    <span><?= htmlspecialchars($error_msg) ?></span>
</div>
<script>
setTimeout(function(){
    const alert = document.querySelector('.alert-message');
    if(alert) alert.remove();
},3000);
</script>
<?php endif; ?>

<?php if ($login_success): ?>
<div class="alert-message alert-success">
    <i class="bi bi-check-circle-fill"></i>
    <span>Login Successful!</span>
</div>
<script>
setTimeout(function(){
    window.location.href = "<?= $redirect_page ?>";
}, 2000);
</script>
<?php endif; ?>

<div class="card-custom">
    <div class="form-container">
        <form method="POST" action="login.php">
            <h2>Welcome Back</h2>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                    <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn-custom btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Sign In</span>
                </button>
                
                <button type="button" class="btn-custom btn-register" onclick="window.location.href='register.php';">
                    <i class="bi bi-person-plus"></i>
                    <span>Create Account</span>
                </button>
                
                <button type="button" class="btn-custom btn-forgot" onclick="window.location.href='forgot_password.php';">
                    <i class="bi bi-key"></i>
                    <span>Forgot Password?</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    const password = document.getElementById('password');
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    this.classList.toggle('bi-eye');
    this.classList.toggle('bi-eye-slash');
});
</script>
</body>
</html>