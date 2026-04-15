<?php
session_start();
include('db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM products");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$showToast = false;
$toastType = 'success';
$toastMessage = '';

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity   = $_POST['quantity'];

    try {
    $check = $conn->prepare("SELECT * FROM cart WHERE user_id = :uid AND product_id = :pid");
    $check->bindParam(':uid', $_SESSION['user_id']);
    $check->bindParam(':pid', $product_id);
    $check->execute();

    if ($check->rowCount() > 0) {
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + :qty WHERE user_id = :uid AND product_id = :pid");
        $update->bindParam(':uid', $_SESSION['user_id']);
        $update->bindParam(':pid', $product_id);
        $update->bindParam(':qty', $quantity);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (:uid, :pid, :qty)");
        $insert->bindParam(':uid', $_SESSION['user_id']);
        $insert->bindParam(':pid', $product_id);
        $insert->bindParam(':qty', $quantity);
        $insert->execute();
    }

    $showToast = true;
        $toastType = 'success';
        $toastMessage = 'Product Add To Cart Successfully!';
    } catch (Exception $e) {
        $showToast = true;
        $toastType = 'danger';
        $toastMessage = 'Product Add To Cart Failed!';
    }
}

$cart_stmt = $conn->prepare("SELECT p.name, p.price, c.quantity, p.image 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = :uid");
$cart_stmt->bindParam(':uid', $_SESSION['user_id']);
$cart_stmt->execute();
$cart_items = $cart_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --bg-primary: #0b2447;
    --bg-secondary: #19376d;
    --bg-accent: #576cbc;
    --surface-bg: rgba(255, 255, 255, 0.08);
    --logout-btn: #a63d40;
    --logout-btn-hover: #8b2f32;
    --cart-btn: #1f7a5a;
    --cart-btn-hover: #186445;
    --checkout-btn: #5d4b9c;
    --checkout-btn-hover: #4c3d82;
    --search-btn: #c95d2b;
    --search-btn-hover: #b34c1f;
    --toast-success: #2b7250;
    --toast-danger: #aa3e3e;
    --card-border: rgba(255,255,255,0.1);
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    background: linear-gradient(145deg, var(--bg-primary) 0%, var(--bg-secondary) 50%, var(--bg-accent) 100%);
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    padding: 1.5rem;
    color: #ffffff;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
}

/* Header Card */
.user-header {
    background: var(--surface-bg);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid var(--card-border);
    border-radius: 24px;
    padding: 1.5rem 2rem;
    margin-bottom: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
}

.user-header h2 {
    font-weight: 600;
    font-size: 1.8rem;
    margin: 0;
    letter-spacing: -0.02em;
}

/* Buttons - each with distinct color, single icon */
.btn-logout {
    background: var(--logout-btn);
    border: none;
    color: white;
    font-weight: 600;
    padding: 0.75rem 1.8rem;
    border-radius: 40px;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 6px 16px rgba(166, 61, 64, 0.4);
}

.btn-logout:hover {
    background: var(--logout-btn-hover);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(139, 47, 50, 0.5);
}

.btn-cart {
    background: var(--cart-btn);
    border: none;
    color: white;
    font-weight: 600;
    padding: 0.6rem 1.2rem;
    border-radius: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    box-shadow: 0 6px 16px rgba(31, 122, 90, 0.4);
    width: 100%;
}

.btn-cart:hover {
    background: var(--cart-btn-hover);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(24, 100, 69, 0.5);
}

.btn-checkout {
    background: var(--checkout-btn);
    border: none;
    color: white;
    font-weight: 600;
    padding: 0.9rem 2rem;
    border-radius: 40px;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 1.1rem;
    box-shadow: 0 6px 16px rgba(93, 75, 156, 0.4);
    text-decoration: none;
}

.btn-checkout:hover {
    background: var(--checkout-btn-hover);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(76, 61, 130, 0.5);
    color: white;
}

#searchBtn {
    background: var(--search-btn);
    border: none;
    color: white;
    font-weight: 600;
    padding: 0.8rem 1.8rem;
    border-radius: 40px;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 6px 16px rgba(201, 93, 43, 0.4);
    margin-bottom: 0;
}

#searchBtn:hover {
    background: var(--search-btn-hover);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(179, 76, 31, 0.5);
}

/* Product Cards */
.product-card {
    background: var(--surface-bg);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid var(--card-border);
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    height: 100%;
}

.product-card img {
    height: 240px;
    width: 100%;
    object-fit: cover;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.product-body {
    padding: 1.5rem;
}

.product-body h4 {
    font-weight: 700;
    font-size: 1.4rem;
    margin-bottom: 0.5rem;
}

.description {
    color: rgba(255,255,255,0.8);
    font-weight: 400;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.price {
    font-weight: 700;
    font-size: 1.4rem;
    color: #ffd966;
    margin-bottom: 1.2rem;
}

/* Form elements */
.form-control {
    background: rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 30px;
    padding: 0.7rem 1.2rem;
    color: white;
}

.form-control:focus {
    background: rgba(0, 0, 0, 0.5);
    border-color: rgba(255,255,255,0.4);
    box-shadow: 0 0 0 3px rgba(255,255,255,0.1);
    color: white;
}

.form-control::placeholder {
    color: rgba(255,255,255,0.6);
}

.quantity-label {
    color: rgba(255,255,255,0.9);
    font-weight: 500;
    margin-bottom: 0.3rem;
    display: block;
}

/* Cart Table */
.cart-table {
    background: var(--surface-bg);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid var(--card-border);
    border-radius: 24px;
    padding: 1rem;
    overflow: hidden;
}

.table-dark {
    background: transparent;
}

.table-dark thead {
    background: rgba(0, 0, 0, 0.4);
}

.table-dark tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.cart-img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 16px;
    border: 2px solid rgba(255,255,255,0.2);
}

/* Search Bar */
#searchBar {
    background: rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 40px;
    padding: 0.9rem 1.5rem;
    color: white;
    font-size: 1rem;
}

.input-group {
    margin-bottom: 2rem;
}

/* Alerts - no transitions */
.alert-fixed {
    position: fixed;
    top: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1100;
    max-width: 460px;
    width: 90%;
    border-radius: 50px;
    padding: 1rem 2rem;
    font-weight: 600;
    border: none;
    color: white;
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

.alert-success {
    background: var(--toast-success);
}

.alert-danger {
    background: var(--toast-danger);
}

/* Section Headers */
h3 {
    font-weight: 700;
    margin-bottom: 1.5rem;
    letter-spacing: -0.02em;
    border-left: 5px solid #ffd966;
    padding-left: 1.2rem;
}

/* Total Price */
.fs-5.fw-bold {
    background: rgba(0, 0, 0, 0.2);
    display: inline-block;
    padding: 0.6rem 1.5rem;
    border-radius: 40px;
    margin-top: 1rem;
}

/* Remove all transitions */
.btn, .alert-fixed, .product-card, .form-control, .user-header {
    transition: none;
}

/* Ensure no content is blocked */
.container {
    position: relative;
    z-index: 1;
}

/* Empty cart message */
.container > p:last-child {
    background: rgba(0,0,0,0.2);
    padding: 1rem 1.5rem;
    border-radius: 30px;
    display: inline-block;
}
</style>
</head>
<body>

<div class="container">
<div class="user-header">
  <h2><i class="bi bi-person-circle me-2"></i>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
  <a href="logout.php" class="btn btn-logout">
    <i class="bi bi-box-arrow-right"></i>Logout
  </a>
</div>

<?php if($showToast): ?>
<div class="alert alert-<?php echo $toastType; ?> alert-fixed" role="alert" id="alertMessage">
    <?php if($toastType == 'success'): ?>
        <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($toastMessage); ?>
    <?php else: ?>
        <i class="bi bi-x-circle-fill me-2"></i><?php echo htmlspecialchars($toastMessage); ?>
    <?php endif; ?>
</div>
<script>
(function(){
    const alert = document.getElementById('alertMessage');
    if(alert){
        setTimeout(function(){
            alert.remove();
        }, 4000);
    }
})();
</script>
<?php endif; ?>

<div class="input-group">
  <input type="text" id="searchBar" class="form-control" placeholder="Search for products...">
  <button class="btn" type="button" id="searchBtn" onclick="filterProducts()">
    <i class="bi bi-search"></i>Search
  </button>
</div>

<h3><i class="bi bi-bag me-2"></i>Product Catalog</h3>
<div class="row g-4" id="productList">
<?php if (count($products) > 0): ?>
  <?php foreach ($products as $product): ?>
    <div class="col-sm-6 col-lg-4 product-item">
      <div class="card product-card h-100">
        <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
        <div class="product-body">
          <h4><?php echo htmlspecialchars($product['name']); ?></h4>
          <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
          <p class="price"><i class="bi bi-currency-dollar me-1"></i>RM <?php echo number_format($product['price'],2); ?></p>

          <form method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <div class="mb-3">
              <label class="quantity-label"><i class="bi bi-sort-numeric-up me-1"></i>Quantity:</label>
              <input type="number" name="quantity" value="1" min="1" class="form-control" required>
            </div>
            <button type="submit" name="add_to_cart" class="btn btn-cart">
              <i class="bi bi-cart-plus"></i>Add to Cart
            </button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p class="ms-3">No products available.</p>
<?php endif; ?>
</div>

<h3 class="mt-5"><i class="bi bi-cart me-2"></i>Your Cart</h3>
<?php if (count($cart_items) > 0): ?>
<div class="table-responsive cart-table">
  <table class="table table-dark mb-0 align-middle">
    <thead>
    <tr>
      <th><i class="bi bi-image me-1"></i>Image</th>
      <th><i class="bi bi-box me-1"></i>Product</th>
      <th><i class="bi bi-currency-dollar me-1"></i>Price (RM)</th>
      <th><i class="bi bi-123 me-1"></i>Qty</th>
      <th><i class="bi bi-calculator me-1"></i>Total (RM)</th>
    </tr>
    </thead>
    <tbody>
    <?php $total = 0; ?>
    <?php foreach ($cart_items as $item): ?>
      <tr>
        <td><img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" class="cart-img" alt="Image"></td>
        <td><?php echo htmlspecialchars($item['name']); ?></td>
        <td>RM <?php echo number_format($item['price'], 2); ?></td>
        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
        <td>RM <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
      </tr>
      <?php $total += $item['price'] * $item['quantity']; ?>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<p class="fs-5 fw-bold"><i class="bi bi-cash-stack me-2"></i>Total: RM <?php echo number_format($total,2); ?></p>
<a href="checkout.php" class="btn btn-checkout">
  <i class="bi bi-credit-card"></i>Proceed to Checkout
</a>
<?php else: ?>
  <p>Your cart is currently empty.</p>
<?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterProducts() {
  const input = document.getElementById('searchBar');
  const filter = input.value.toLowerCase();
  const products = document.getElementsByClassName('product-item');

  for (let i = 0; i < products.length; i++) {
    const name = products[i].getElementsByTagName('h4')[0];
    const txtValue = name.textContent || name.innerText;
    products[i].style.display = txtValue.toLowerCase().includes(filter) ? "" : "none";
  }
}
</script>
</body>
</html>