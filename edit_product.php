<?php
session_start();
include('db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

$message = "";
$message_type = "";

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
    $stmt->bindParam(':id', $product_id);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo "Product not found!";
        exit;
    }
} else {
    echo "Product ID is required!";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = $_POST['name'];
    $description = $_POST['description'];
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];

    if (!empty($_FILES['image']['name'])) {
        $image      = $_FILES['image']['name'];
        $image_temp = $_FILES['image']['tmp_name'];
        $image_path = "uploads/" . $image;
        if (!move_uploaded_file($image_temp, $image_path)) {
            $message = "Upload Image failed!";
            $message_type = "danger";
            $image = $product['image'];
        }
    } else {
        $image = $product['image'];
    }

    if ($message == "") {
        $query = "UPDATE products
                  SET name = :name, description = :description,
                      price = :price, stock = :stock, image = :image
                  WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':name',        $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price',       $price);
        $stmt->bindParam(':stock',       $stock);
        $stmt->bindParam(':image',       $image);
        $stmt->bindParam(':id',          $product_id);

        if ($stmt->execute()) {
            $message = "Update Product Successfully!";
            $message_type = "success";
        } else {
            $message = "Update Product failed!";
            $message_type = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --body-bg: linear-gradient(135deg, #1e1e2f 0%, #2d2d44 100%);
    --card-bg: #2a2a3a;
    --text-primary: #ffffff;
    --text-secondary: #b0b0c0;
    --input-bg: #35354a;
    --input-border: #4a4a62;
    --btn-update-bg: #e67e22;
    --btn-update-hover: #d35400;
    --btn-back-bg: #3498db;
    --btn-back-hover: #2980b9;
    --success-bg: #27ae60;
    --error-bg: #e74c3c;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    transition: none !important;
}

body {
    min-height: 100vh;
    font-family: 'Inter', sans-serif;
    background: var(--body-bg);
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.container {
    width: 100%;
    max-width: 900px;
}

.form-card {
    background: var(--card-bg);
    border-radius: 28px;
    padding: 40px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

h2 {
    font-weight: 700;
    font-size: 32px;
    text-align: center;
    margin-bottom: 35px;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    letter-spacing: -0.5px;
}

h2 i {
    font-size: 36px;
    color: #f39c12;
}

.form-label {
    color: var(--text-primary);
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 8px;
    display: block;
    letter-spacing: 0.3px;
}

.form-control {
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    border-radius: 16px;
    padding: 14px 18px;
    font-size: 15px;
    color: var(--text-primary);
    width: 100%;
    position: relative;
    z-index: 1;
}

.form-control:focus {
    outline: none;
    border-color: #f39c12;
    background: var(--input-bg);
    color: var(--text-primary);
}

textarea.form-control {
    resize: vertical;
    min-height: 120px;
}

.form-control::placeholder {
    color: var(--text-secondary);
    opacity: 0.7;
}

.img-preview {
    margin-top: 16px;
}

.img-preview p {
    color: var(--text-secondary);
    font-size: 14px;
    margin-bottom: 10px;
    font-weight: 500;
}

.img-preview img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 18px;
    border: 3px solid #f39c12;
    box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.5);
}

.btn-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    width: 100%;
    padding: 16px 24px;
    border: none;
    border-radius: 16px;
    font-weight: 600;
    font-size: 16px;
    color: white;
    cursor: pointer;
    text-decoration: none;
    letter-spacing: 0.3px;
}

.btn-update {
    background: var(--btn-update-bg);
}

.btn-update:hover {
    background: var(--btn-update-hover);
    color: white;
}

.btn-back {
    background: var(--btn-back-bg);
}

.btn-back:hover {
    background: var(--btn-back-hover);
    color: white;
}

.btn-custom i {
    font-size: 20px;
}

.alert-message {
    position: fixed;
    top: 25px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1000;
    padding: 16px 30px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.4);
    max-width: 500px;
    width: calc(100% - 50px);
    font-size: 15px;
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
    margin-bottom: 25px;
}

.mb-4 {
    margin-bottom: 30px;
}

.mt-3 {
    margin-top: 20px;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -12px;
}

.col-md-6 {
    flex: 0 0 50%;
    max-width: 50%;
    padding: 0 12px;
}

@media (max-width: 768px) {
    body {
        padding: 15px;
    }
    
    .form-card {
        padding: 25px;
    }
    
    h2 {
        font-size: 28px;
        margin-bottom: 25px;
    }
    
    h2 i {
        font-size: 30px;
    }
    
    .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
        margin-bottom: 25px;
    }
    
    .row {
        margin: 0;
    }
    
    .btn-custom {
        padding: 14px 20px;
    }
    
    .img-preview img {
        width: 120px;
        height: 120px;
    }
}

@media (max-width: 480px) {
    .form-card {
        padding: 20px;
    }
    
    h2 {
        font-size: 24px;
    }
    
    h2 i {
        font-size: 26px;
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
setTimeout(function(){
    const alert = document.querySelector('.alert-message');
    if(alert) alert.remove();
},4000);
</script>
<?php endif; ?>

<div class="container">
    <div class="form-card">
        <h2><i class="bi bi-pencil-square"></i> Edit Product</h2>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="price" class="form-label">Price (RM)</label>
                    <input type="number" id="price" name="price" step="0.01" class="form-control" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="number" id="stock" name="stock" class="form-control" value="<?php echo htmlspecialchars($product['stock']); ?>" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">Product Image</label>
                <input type="file" id="image" name="image" accept="image/*" class="form-control">
                <div class="img-preview">
                    <p>Current Image:</p>
                    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
                </div>
            </div>

            <button type="submit" class="btn-custom btn-update">
                <i class="bi bi-check2-circle"></i>
                <span>Update Product</span>
            </button>

            <a href="admin_dashboard.php" class="btn-custom btn-back mt-3">
                <i class="bi bi-arrow-left-circle-fill"></i>
                <span>Back to Dashboard</span>
            </a>
        </form>
    </div>
</div>

</body>
</html>