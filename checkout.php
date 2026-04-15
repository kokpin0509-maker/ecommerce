<?php
session_start();
include('db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit;
}

// Delete item from cart
$delete_success = false;
if (isset($_GET['delete'])) {
    $product_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = :uid AND product_id = :pid");
    $stmt->bindParam(':uid', $_SESSION['user_id']);
    $stmt->bindParam(':pid', $product_id);
    $stmt->execute();
    $delete_success = true;
}

// Update item quantity
$update_success = false;
if (isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $new_quantity = $_POST['quantity'];

    if ($new_quantity > 0) {
        $update_stmt = $conn->prepare("UPDATE cart SET quantity = :qty WHERE user_id = :uid AND product_id = :pid");
        $update_stmt->bindParam(':qty', $new_quantity);
        $update_stmt->bindParam(':uid', $_SESSION['user_id']);
        $update_stmt->bindParam(':pid', $product_id);
        $update_stmt->execute();
        $update_success = true;
    }
}

// Fetch cart items
$cart_stmt = $conn->prepare(
    "SELECT c.product_id, p.name, p.price, c.quantity, p.image
     FROM cart c
     JOIN products p ON c.product_id = p.id
     WHERE c.user_id = :uid"
);
$cart_stmt->bindParam(':uid', $_SESSION['user_id']);
$cart_stmt->execute();
$cart_items = $cart_stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Place order
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $address        = $_POST['address'];
    $phone          = $_POST['phone'];
    $payment_method = $_POST['payment_method'];

    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, address, phone, payment_method)
                            VALUES (:uid, :total, :addr, :phone, :pay)");
    $stmt->bindParam(':uid', $_SESSION['user_id']);
    $stmt->bindParam(':total', $total);
    $stmt->bindParam(':addr', $address);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':pay', $payment_method);
    $stmt->execute();

    $order_id = $conn->lastInsertId();

    foreach ($cart_items as $item) {
        $oi_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price)
                                   VALUES (:oid, :pid, :qty, :price)");
        $oi_stmt->bindParam(':oid', $order_id);
        $oi_stmt->bindParam(':pid', $item['product_id']);
        $oi_stmt->bindParam(':qty', $item['quantity']);
        $oi_stmt->bindParam(':price', $item['price']);
        $oi_stmt->execute();
    }

    $clear_cart = $conn->prepare("DELETE FROM cart WHERE user_id = :uid");
    $clear_cart->bindParam(':uid', $_SESSION['user_id']);
    $clear_cart->execute();

    header("Location: order_confirmation.php?order_id=$order_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --bg-gradient: linear-gradient(145deg, #0b2b40 0%, #1a5f7a 50%, #2790b0 100%);
    --surface-bg: rgba(255, 255, 255, 0.1);
    --back-btn: #e36414;
    --back-btn-hover: #c7510c;
    --delete-btn: #b23b2c;
    --delete-btn-hover: #922e22;
    --update-btn: #0f7b6b;
    --update-btn-hover: #0b6356;
    --place-btn: #5d4b9c;
    --place-btn-hover: #4c3d82;
    --alert-delete-bg: #2b7250;
    --alert-update-bg: #2b6f7a;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    background: var(--bg-gradient);
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    padding: 2rem 1.5rem;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    -webkit-font-smoothing: antialiased;
}

.checkout-card {
    background: var(--surface-bg);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 36px;
    padding: 2rem 2.5rem;
    width: 100%;
    max-width: 1300px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    margin: 0;
    color: #fff;
}

h1, h2, h3 {
    font-weight: 600;
    letter-spacing: -0.02em;
    color: white;
    text-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

/* Table */
.table-dark {
    background: transparent;
    border-radius: 24px;
    overflow: hidden;
}
.table-dark thead {
    background: rgba(0, 40, 50, 0.7);
    font-weight: 600;
}
.table-dark tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.table-dark tbody tr:hover {
    background: rgba(255,255,255,0.15);
}
.cart-table img {
    width: 90px;
    height: 90px;
    object-fit: cover;
    border-radius: 20px;
    border: 2px solid rgba(255,255,255,0.3);
}

/* Buttons — all distinct, only one icon per button */
.btn-back {
    background: var(--back-btn);
    border: none;
    color: white;
    font-weight: 600;
    padding: 0.7rem 1.8rem;
    border-radius: 60px;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 10px 20px rgba(227, 100, 20, 0.3);
}
.btn-back:hover {
    background: var(--back-btn-hover);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 15px 25px rgba(199, 81, 12, 0.4);
}

.btn-delete {
    background: var(--delete-btn);
    border: none;
    color: white;
    font-weight: 600;
    padding: 0.5rem 1.2rem;
    border-radius: 40px;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 8px 16px rgba(178, 59, 44, 0.3);
}
.btn-delete:hover {
    background: var(--delete-btn-hover);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 12px 22px rgba(146, 46, 34, 0.4);
}

.btn-update {
    background: var(--update-btn);
    border: none;
    color: white;
    font-weight: 600;
    padding: 0.5rem 1.2rem;
    border-radius: 40px;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 8px 16px rgba(15, 123, 107, 0.3);
}
.btn-update:hover {
    background: var(--update-btn-hover);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 12px 22px rgba(11, 99, 86, 0.4);
}

.btn-place {
    background: var(--place-btn);
    border: none;
    color: white;
    font-weight: 700;
    padding: 1rem 2rem;
    border-radius: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.7rem;
    font-size: 1.2rem;
    box-shadow: 0 12px 24px rgba(93, 75, 156, 0.4);
}
.btn-place:hover {
    background: var(--place-btn-hover);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 18px 30px rgba(76, 61, 130, 0.5);
}

/* Form elements */
.form-control, .form-select {
    background: rgba(0, 20, 30, 0.5);
    border: 1.5px solid rgba(255,255,255,0.2);
    border-radius: 40px;
    color: white;
    padding: 0.9rem 1.5rem;
    font-weight: 500;
    backdrop-filter: blur(5px);
}
.form-control:focus, .form-select:focus {
    background: rgba(0, 30, 40, 0.7);
    border-color: rgba(255,215,0,0.5);
    box-shadow: 0 0 0 4px rgba(255,215,0,0.2);
    color: white;
}
.form-select option {
    background: #1f4b5e;
    color: white;
}
.invalid-feedback {
    font-weight: 500;
    color: #ffbc6e;
}

/* alerts — no transitions/animations, just visibility */
.alert-fixed {
    position: fixed;
    top: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1100;
    max-width: 460px;
    width: 90%;
    border-radius: 60px;
    padding: 16px 28px;
    font-weight: 600;
    border: none;
    color: white;
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}
.alert-empty {
    background: #9b6b2b;
}
.alert-success {
    background: var(--alert-delete-bg);
}
.alert-update {
    background: var(--alert-update-bg);
}

/* remove any transition effects for immediate show/hide */
.alert-fixed {
    transition: none;
}

/* Small quantity input */
.form-control.me-2 {
    width: 90px;
    text-align: center;
}
</style>
</head>
<body>

<div class="checkout-card">
    <h1 class="mb-4 text-center"><i class="bi bi-credit-card-2-front-fill me-2"></i>Checkout</h1>

    <a href="user_dashboard.php" class="btn btn-back mb-5">
        <i class="bi bi-arrow-left-short"></i> Back to Dashboard
    </a>

    <?php if($delete_success): ?>
        <div class="alert alert-success alert-fixed" role="alert" id="delete-alert">
            <i class="bi bi-check-circle me-2"></i> Delete Successfully!
        </div>
        <script>
            (function(){
                const alert = document.getElementById('delete-alert');
                if(alert) {
                    setTimeout(function(){
                        alert.remove();
                    }, 4000);
                }
            })();
        </script>
    <?php endif; ?>

    <?php if($update_success): ?>
        <div class="alert alert-update alert-fixed" role="alert" id="update-alert">
            <i class="bi bi-check-circle me-2"></i> Update Successfully!
        </div>
        <script>
            (function(){
                const alert = document.getElementById('update-alert');
                if(alert) {
                    setTimeout(function(){
                        alert.remove();
                    }, 4000);
                }
            })();
        </script>
    <?php endif; ?>

    <h2 class="mb-3"><i class="bi bi-cart-check me-2"></i>Your Cart</h2>

    <?php if (count($cart_items) > 0): ?>
    <div class="table-responsive">
        <table class="table table-dark table-hover cart-table align-middle">
            <thead>
                <tr>
                    <th><i class="bi bi-image me-1"></i> Image</th>
                    <th><i class="bi bi-box me-1"></i> Product</th>
                    <th><i class="bi bi-currency-dollar me-1"></i> Price (RM)</th>
                    <th><i class="bi bi-sort-numeric-up me-1"></i> Quantity</th>
                    <th><i class="bi bi-calculator me-1"></i> Total (RM)</th>
                    <th><i class="bi bi-trash me-1"></i> Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="Product"></td>
                    <td class="fw-semibold"><?php echo htmlspecialchars($item['name']); ?></td>
                    <td>RM <?php echo number_format($item['price'], 2); ?></td>
                    <td>
                        <form method="POST" class="d-flex">
                            <input type="number" name="quantity" value="<?php echo (int)$item['quantity']; ?>" min="1" class="form-control me-2" style="width: 85px;" required>
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <button type="submit" name="update_quantity" class="btn btn-update btn-sm">
                                <i class="bi bi-arrow-repeat"></i> Update
                            </button>
                        </form>
                    </td>
                    <td class="fw-bold">RM <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    <td>
                        <a href="checkout.php?delete=<?php echo $item['product_id']; ?>" class="btn btn-delete btn-sm" onclick="return confirm('Delete this item?');">
                            <i class="bi bi-x-lg"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <form method="POST" class="needs-validation mt-5" novalidate>
        <h3 class="mb-3"><i class="bi bi-truck me-2"></i>Shipping Information</h3>

        <div class="mb-4">
            <label for="address" class="form-label"><i class="bi bi-geo-alt me-1"></i> Address</label>
            <input id="address" name="address" type="text" class="form-control" required>
            <div class="invalid-feedback">Please enter your address.</div>
        </div>

        <div class="mb-4">
            <label for="phone" class="form-label"><i class="bi bi-telephone me-1"></i> Phone</label>
            <input id="phone" name="phone" type="text" class="form-control" required>
            <div class="invalid-feedback">Please enter your phone number.</div>
        </div>

        <h3 class="mt-5 mb-3"><i class="bi bi-credit-card me-2"></i>Payment Method</h3>

        <div class="mb-5">
            <label for="payment_method" class="form-label"><i class="bi bi-wallet2 me-1"></i> Choose a method</label>
            <select id="payment_method" name="payment_method" class="form-select" required>
                <option value="" disabled selected>Select...</option>
                <option value="credit_card">Credit Card</option>
                <option value="online_banking">Online Banking</option>
                <option value="Cash">Cash</option>
                <option value="Touch NGO Ewallet">Touch NGO Ewallet</option>
            </select>
            <div class="invalid-feedback">Please choose a payment method.</div>
        </div>

        <button type="submit" name="place_order" class="btn btn-place w-100">
            <i class="bi bi-bag-check"></i> Place Order Now
        </button>
    </form>

    <?php else: ?>
        <div class="alert alert-empty mt-4 d-inline-flex align-items-center gap-3 px-4 py-3 rounded-5">
            <i class="bi bi-exclamation-triangle-fill fs-4"></i> Your cart is empty.
        </div>
    <?php endif; ?>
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