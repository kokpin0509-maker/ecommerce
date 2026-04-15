<?php
session_start();
include('db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$message = "";

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    try {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
        $stmt->bindParam(':id', $delete_id, PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $message = "Delete Product Successfully!";
        } else {
            $message = "Delete Product failed!";
        }
    } catch (Exception $e) {
        $message = "Delete Product failed!";
    }
    header("Location: admin_dashboard.php?msg=" . urlencode($message));
    exit;
}

if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
}

$stmt = $conn->prepare("SELECT * FROM products");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --body-bg: #0f172a;
    --card-bg: #1e293b;
    --text-primary: #f1f5f9;
    --text-secondary: #94a3b8;
    --input-bg: #334155;
    --input-border: #475569;
    --table-header: #374151;
    --table-row-hover: #2d3748;
    --btn-add-bg: #10b981;
    --btn-add-hover: #059669;
    --btn-edit-bg: #f59e0b;
    --btn-edit-hover: #d97706;
    --btn-delete-bg: #ef4444;
    --btn-delete-hover: #dc2626;
    --btn-search-bg: #3b82f6;
    --btn-search-hover: #2563eb;
    --btn-logout-bg: #6366f1;
    --btn-logout-hover: #4f46e5;
    --alert-bg: #10b981;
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
    color: var(--text-primary);
    padding: 0;
}

.container {
    max-width: 100%;
    padding: 32px;
}

.card-dashboard {
    background: var(--card-bg);
    border-radius: 0;
    padding: 32px;
    box-shadow: none;
}

.welcome-text {
    font-weight: 700;
    font-size: 24px;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 12px;
}

.welcome-text i {
    font-size: 28px;
    color: var(--btn-add-bg);
}

.btn-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px 24px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 15px;
    color: white;
    cursor: pointer;
    text-decoration: none;
}

.btn-add {
    background: var(--btn-add-bg);
}

.btn-add:hover {
    background: var(--btn-add-hover);
    color: white;
}

.btn-edit {
    background: var(--btn-edit-bg);
}

.btn-edit:hover {
    background: var(--btn-edit-hover);
    color: white;
}

.btn-delete {
    background: var(--btn-delete-bg);
}

.btn-delete:hover {
    background: var(--btn-delete-hover);
    color: white;
}

.btn-search {
    background: var(--btn-search-bg);
}

.btn-search:hover {
    background: var(--btn-search-hover);
    color: white;
}

.btn-logout {
    background: var(--btn-logout-bg);
}

.btn-logout:hover {
    background: var(--btn-logout-hover);
    color: white;
}

.btn-custom i {
    font-size: 18px;
}

.search-container {
    display: flex;
    gap: 12px;
    max-width: 500px;
}

.search-input {
    flex: 1;
    background: var(--input-bg);
    border: 2px solid var(--input-border);
    border-radius: 12px;
    padding: 12px 18px;
    font-size: 15px;
    color: var(--text-primary);
}

.search-input:focus {
    outline: none;
    border-color: var(--btn-search-bg);
}

.search-input::placeholder {
    color: var(--text-secondary);
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    font-size: 22px;
    color: var(--btn-edit-bg);
}

.table-responsive {
    border-radius: 12px;
    overflow: hidden;
}

.product-table {
    width: 100%;
    margin-bottom: 0;
    background: var(--input-bg);
    color: var(--text-primary);
}

.product-table thead {
    background: var(--table-header);
}

.product-table th {
    padding: 16px;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
}

.product-table td {
    padding: 16px;
    vertical-align: middle;
    border-color: var(--input-border);
}

.product-table tbody tr:hover {
    background: var(--table-row-hover);
}

.product-table img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}

.alert-message {
    position: fixed;
    top: 24px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1000;
    padding: 16px 28px;
    border-radius: 12px;
    background: var(--alert-bg);
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    font-size: 15px;
}

.alert-message i {
    font-size: 20px;
}

.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
}

@media (max-width: 768px) {
    .container {
        padding: 20px;
    }
    
    .card-dashboard {
        padding: 20px;
    }
    
    .welcome-text {
        font-size: 20px;
    }
    
    .search-container {
        flex-direction: column;
        max-width: 100%;
    }
}
</style>
</head>
<body>

<?php if($message != ""): ?>
<div class="alert-message">
    <i class="bi bi-info-circle-fill"></i>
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
    <div class="card-dashboard">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
            <h1 class="welcome-text">
                <i class="bi bi-person-fill-gear"></i>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </h1>
            <a href="admin_dashboard.php?logout=true" class="btn-custom btn-logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-3 mb-4">
            <a href="add_product.php" class="btn-custom btn-add">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Add Product</span>
            </a>
            <div class="search-container">
                <input type="text" id="searchBar" class="search-input" placeholder="Search product name...">
                <button class="btn-custom btn-search" onclick="filterTable()">
                    <i class="bi bi-search"></i>
                    <span>Search</span>
                </button>
            </div>
        </div>

        <h2 class="section-title">
            <i class="bi bi-boxes"></i>
            <span>Product List</span>
        </h2>

        <div class="table-responsive">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price (RM)</th>
                        <th>Stock</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productBody">
                    <?php foreach ($products as $index => $product): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td class="prod-name"><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['description']); ?></td>
                        <td>RM <?php echo htmlspecialchars($product['price']); ?></td>
                        <td><?php echo htmlspecialchars($product['stock']); ?></td>
                        <td>
                            <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Product">
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn-custom btn-edit">
                                    <i class="bi bi-pencil-square"></i>
                                    <span>Edit</span>
                                </a>
                                <a href="admin_dashboard.php?delete_id=<?php echo $product['id']; ?>" class="btn-custom btn-delete" onclick="return confirm('Are you sure you want to delete this product?');">
                                    <i class="bi bi-trash-fill"></i>
                                    <span>Delete</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterTable() {
    const query = document.getElementById('searchBar').value.toLowerCase();
    const rows = document.querySelectorAll('#productBody tr');
    rows.forEach(row => {
        const name = row.querySelector('.prod-name').textContent.toLowerCase();
        row.style.display = name.includes(query) ? '' : 'none';
    });
}
</script>
</body>
</html>