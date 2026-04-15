<?php
session_start();
include('db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

$message = "";
$message_type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];

    $checkQuery = "SELECT COUNT(*) FROM products WHERE name = :name";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bindParam(':name', $name);
    $stmtCheck->execute();
    $count = $stmtCheck->fetchColumn();

    if ($count > 0) {
        $message = "Add Product failed! Product already exists.";
        $message_type = "danger";
    } else {
        if (!empty($_FILES['image']['name'])) {
            $image      = $_FILES['image']['name'];
            $image_temp = $_FILES['image']['tmp_name'];
            $image_path = "uploads/" . $image;
            if (!move_uploaded_file($image_temp, $image_path)) {
                $message = "Upload Image failed!";
                $message_type = "danger";
                $image = '';
            }
        } else {
            $image = '';
        }

        if ($message == "") {
            $query = "INSERT INTO products (name, description, price, stock, image)
                      VALUES (:name, :description, :price, :stock, :image)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':stock', $stock);
            $stmt->bindParam(':image', $image);

            if ($stmt->execute()) {
                $message = "Add Product Successfully!";
                $message_type = "success";
            } else {
                $message = "Add Product failed!";
                $message_type = "danger";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Add Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --bg-gradient-start: #0c1b33;
    --bg-gradient-end: #1d3b5c;
    --card-bg: #1e2f47;
    --input-bg: #253a54;
    --input-border: #314d6b;
    --text-primary: #f0f5fa;
    --text-secondary: #b8cdde;
    --accent-gold: #f0b27a;
    --btn-add: #9b6b43;
    --btn-add-hover: #7e5535;
    --btn-back: #4f7e7e;
    --btn-back-hover: #3d6363;
    --success-bg: #2d6b5c;
    --danger-bg: #b34b4b;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    transition: none !important;
}

body {
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: linear-gradient(145deg, var(--bg-gradient-start), var(--bg-gradient-end));
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.container {
    width: 100%;
    max-width: 880px;
    margin: 0 auto;
}

.form-card {
    background: var(--card-bg);
    border-radius: 48px;
    padding: 48px;
    box-shadow: 0 30px 50px -20px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

h2 {
    font-weight: 700;
    font-size: 36px;
    text-align: center;
    margin-bottom: 40px;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    letter-spacing: -0.02em;
}

h2 i {
    font-size: 38px;
    color: var(--accent-gold);
}

.form-label {
    color: var(--text-primary);
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-label i {
    font-size: 18px;
    color: var(--accent-gold);
}

.form-control {
    background: var(--input-bg);
    border: 1.5px solid var(--input-border);
    border-radius: 24px;
    padding: 16px 22px;
    font-size: 15px;
    color: var(--text-primary);
    width: 100%;
    position: relative;
    z-index: 1;
}

.form-control:focus {
    outline: none;
    border-color: var(--accent-gold);
    background: var(--input-bg);
    box-shadow: 0 0 0 4px rgba(240, 178, 122, 0.15);
    color: var(--text-primary);
}

.form-control::placeholder {
    color: var(--text-secondary);
    opacity: 0.6;
}

textarea.form-control {
    resize: vertical;
    min-height: 140px;
}

.btn-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    width: 100%;
    padding: 18px 28px;
    border: none;
    border-radius: 40px;
    font-weight: 700;
    font-size: 17px;
    color: white;
    cursor: pointer;
    text-decoration: none;
}

.btn-add {
    background: var(--btn-add);
}

.btn-add:hover {
    background: var(--btn-add-hover);
    color: white;
}

.btn-back {
    background: var(--btn-back);
}

.btn-back:hover {
    background: var(--btn-back-hover);
    color: white;
}

.btn-custom i {
    font-size: 24px;
}

.alert-message {
    position: fixed;
    top: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1100;
    padding: 18px 36px;
    border-radius: 100px;
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.4);
    max-width: 500px;
    width: calc(100% - 60px);
    font-size: 16px;
    border: none;
}

.alert-success {
    background: var(--success-bg);
}

.alert-danger {
    background: var(--danger-bg);
}

.alert-message i {
    font-size: 26px;
}

.mb-3 {
    margin-bottom: 30px;
}

.mb-4 {
    margin-bottom: 40px;
}

.mt-3 {
    margin-top: 28px;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -16px;
}

.col-md-6 {
    flex: 0 0 50%;
    max-width: 50%;
    padding: 0 16px;
}

.invalid-feedback {
    color: #ffb5a0;
    font-size: 14px;
    margin-top: 8px;
    font-weight: 500;
    padding-left: 8px;
}

@media (max-width: 768px) {
    body {
        padding: 16px;
    }
    
    .form-card {
        padding: 32px;
        border-radius: 40px;
    }
    
    h2 {
        font-size: 30px;
        margin-bottom: 32px;
    }
    
    h2 i {
        font-size: 32px;
    }
    
    .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .row {
        margin: 0;
    }
    
    .btn-custom {
        padding: 16px 24px;
        font-size: 16px;
    }
    
    .form-control {
        padding: 14px 20px;
    }
}

@media (max-width: 480px) {
    body {
        padding: 12px;
    }
    
    .form-card {
        padding: 24px;
        border-radius: 32px;
    }
    
    h2 {
        font-size: 26px;
    }
    
    h2 i {
        font-size: 26px;
    }
    
    .btn-custom {
        padding: 14px 20px;
        font-size: 15px;
    }
    
    .btn-custom i {
        font-size: 22px;
    }
    
    .alert-message {
        padding: 14px 24px;
        font-size: 14px;
        width: calc(100% - 40px);
    }
}
</style>
</head>
<body>

<?php if ($message != ""): ?>
<div class="alert-message <?php echo $message_type=='success'?'alert-success':'alert-danger'; ?>">
    <i class="bi <?php echo $message_type=='success'?'bi-check-circle-fill':'bi-x-circle-fill'; ?>"></i>
    <span><?php echo htmlspecialchars($message); ?></span>
</div>
<script>
(function(){
    const alert = document.querySelector('.alert-message');
    if(alert) {
        setTimeout(function(){
            alert.remove();
        }, 4000);
    }
})();
</script>
<?php endif; ?>

<div class="container">
    <div class="form-card">
        <h2><i class="bi bi-plus-square-fill"></i> Add New Product</h2>

        <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="name" class="form-label">
                    <i class="bi bi-tag-fill"></i>
                    <span>Product Name</span>
                </label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter product name" required>
                <div class="invalid-feedback">Please enter product name.</div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">
                    <i class="bi bi-card-text"></i>
                    <span>Description</span>
                </label>
                <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter product description" required></textarea>
                <div class="invalid-feedback">Please enter description.</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="price" class="form-label">
                        <i class="bi bi-currency-dollar"></i>
                        <span>Price (RM)</span>
                    </label>
                    <input type="number" id="price" name="price" step="0.01" class="form-control" placeholder="0.00" required>
                    <div class="invalid-feedback">Please enter price.</div>
                </div>
                <div class="col-md-6">
                    <label for="stock" class="form-label">
                        <i class="bi bi-boxes"></i>
                        <span>Stock</span>
                    </label>
                    <input type="number" id="stock" name="stock" class="form-control" placeholder="0" required>
                    <div class="invalid-feedback">Please enter stock amount.</div>
                </div>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">
                    <i class="bi bi-image-fill"></i>
                    <span>Product Image</span>
                </label>
                <input type="file" id="image" name="image" accept="image/*" class="form-control">
            </div>

            <button type="submit" class="btn-custom btn-add">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Add Product</span>
            </button>
        </form>

        <a href="admin_dashboard.php" class="btn-custom btn-back mt-3">
            <i class="bi bi-arrow-left-circle-fill"></i>
            <span>Back to Dashboard</span>
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', e => {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
</body>
</html>