<?php
include('db.php');

$success = false;
$error   = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role     = trim($_POST['role']); // 'admin' or 'user'

    if (empty($username) || empty($password) || empty($role)) {
        $error = "All fields are required!";
    } else {
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
        $checkStmt->bindParam(':username', $username);
        $checkStmt->execute();

        if ($checkStmt->rowCount() > 0) {
            $error = "Username already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, password, role) VALUES (:username, :password, :role)";
            $stmt  = $conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':role',     $role);

            try {
                $stmt->execute();
                $success = true;
            } catch (PDOException $e) {
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration</title>

<!-- Bootstrap & Icons -->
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
    --btn-register-bg: #8b5cf6;
    --btn-register-hover: #7c3aed;
    --btn-login-bg: #ec4899;
    --btn-login-hover: #db2777;
    --success-bg: #10b981;
    --error-bg: #ef4444;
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
    color: var(--text-primary);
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

h1 {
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

h1 i {
    font-size: 36px;
    color: var(--btn-register-bg);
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
    color: var(--btn-register-bg);
    font-size: 18px;
}

.form-control, .form-select {
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    border-radius: 20px;
    padding: 16px 20px;
    font-size: 16px;
    color: var(--text-primary);
    width: 100%;
    font-weight: 500;
    position: relative;
    z-index: 1;
}

.form-control::placeholder {
    color: var(--text-secondary);
    opacity: 0.8;
}

.form-control:focus, .form-select:focus {
    outline: none;
    border-color: var(--btn-register-bg);
    background: var(--input-bg);
    color: var(--text-primary);
}

.form-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
    background-size: 16px 12px;
    background-repeat: no-repeat;
    background-position: right 20px center;
    appearance: none;
}

.form-select option {
    background: var(--input-bg);
    color: var(--text-primary);
}

.password-wrapper {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: var(--text-secondary);
    font-size: 22px;
    z-index: 2;
}

.toggle-password:hover {
    color: var(--btn-register-bg);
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
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-register {
    background: var(--btn-register-bg);
}

.btn-register::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 20px 20px;
    z-index: 0;
}

.btn-register i, .btn-register span {
    position: relative;
    z-index: 1;
}

.btn-register:hover {
    background: var(--btn-register-hover);
}

.btn-login {
    background: var(--btn-login-bg);
}

.btn-login::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: repeating-linear-gradient(
        45deg,
        transparent,
        transparent 10px,
        rgba(255,255,255,0.05) 10px,
        rgba(255,255,255,0.05) 20px
    );
    z-index: 0;
}

.btn-login i, .btn-login span {
    position: relative;
    z-index: 1;
}

.btn-login:hover {
    background: var(--btn-login-hover);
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

.alert-success {
    background: var(--success-bg);
}

.alert-danger {
    background: var(--error-bg);
}

.alert-message i {
    font-size: 22px;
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

<?php if ($success): ?>
<div class="alert-message alert-success">
    <i class="bi bi-check-circle-fill"></i>
    <span>Registration Successfully! You can now login.</span>
</div>
<script>
setTimeout(function(){
    const alert = document.querySelector('.alert-message');
    if(alert) alert.remove();
},3000);
</script>
<?php elseif ($error): ?>
<div class="alert-message alert-danger">
    <i class="bi bi-x-circle-fill"></i>
    <span><?= htmlspecialchars($error) ?></span>
</div>
<script>
setTimeout(function(){
    const alert = document.querySelector('.alert-message');
    if(alert) alert.remove();
},3000);
</script>
<?php endif; ?>

<div class="card-custom">
    <form method="POST" action="register.php">
        <h1><i class="bi bi-person-plus-fill"></i> Create Account</h1>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-person-fill"></i> Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter your username" required autocomplete="off">
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-lock-fill"></i> Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required autocomplete="new-password">
                <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label"><i class="bi bi-shield-check"></i> Role</label>
            <select name="role" class="form-select" required>
                <option value="" disabled selected>Select your role</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn-custom btn-register">
                <i class="bi bi-person-plus-fill"></i>
                <span>Register</span>
            </button>
            
            <a href="login.php" class="btn-custom btn-login">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Back to Login</span>
            </a>
        </div>
    </form>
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