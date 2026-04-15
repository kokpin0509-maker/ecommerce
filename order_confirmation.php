<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = $_GET['order_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-primary: #0b1926;
            --bg-secondary: #1d3b4c;
            --card-bg: #ffffff;
            --accent-color: #e68a2e;
            --btn-home-bg: #9b5e3b;
            --btn-home-hover: #7e4b2f;
            --order-box-bg: #2d6b5c;
            --text-dark: #1a2a3a;
            --text-light: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            background: linear-gradient(145deg, var(--bg-primary) 0%, var(--bg-secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .confirm-card {
            background: var(--card-bg);
            border-radius: 48px;
            box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.6);
            padding: 3.5rem 3rem;
            max-width: 650px;
            width: 100%;
            text-align: center;
            margin: 0;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .confirm-card .bi-check-circle-fill {
            font-size: 7rem;
            color: var(--accent-color);
            margin-bottom: 1.5rem;
        }

        .confirm-card h1 {
            font-size: 3.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .confirm-card p {
            color: var(--text-dark);
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            opacity: 0.8;
            font-weight: 400;
        }

        .order-id-box {
            margin: 2rem 0 3rem;
            padding: 1.5rem 2.5rem;
            background: var(--order-box-bg);
            border-radius: 60px;
            color: var(--text-light);
            font-weight: 600;
            font-size: 1.3rem;
            display: inline-block;
            box-shadow: 0 15px 30px -8px rgba(45, 107, 92, 0.5);
        }

        .order-id-box i {
            margin-right: 12px;
            font-size: 1.3rem;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: none;
            font-weight: 600;
            font-size: 1.2rem;
            padding: 1.2rem 3rem;
            border-radius: 60px;
            background: var(--btn-home-bg);
            color: var(--text-light);
            text-decoration: none;
            box-shadow: 0 15px 30px -8px rgba(155, 94, 59, 0.5);
        }

        .btn-home i {
            font-size: 1.4rem;
        }

        .btn-home:hover {
            background: var(--btn-home-hover);
            color: var(--text-light);
        }

        @media (max-width: 576px) {
            body {
                padding: 16px;
            }
            
            .confirm-card {
                padding: 2.5rem 1.5rem;
                border-radius: 36px;
            }
            
            .confirm-card h1 {
                font-size: 2.5rem;
            }
            
            .confirm-card .bi-check-circle-fill {
                font-size: 5rem;
            }
            
            .btn-home {
                font-size: 1.1rem;
                padding: 1rem 2.2rem;
            }
            
            .order-id-box {
                font-size: 1.1rem;
                padding: 1.2rem 1.8rem;
            }
        }

        @media (max-width: 380px) {
            .confirm-card {
                padding: 2rem 1rem;
            }
            
            .confirm-card h1 {
                font-size: 2rem;
            }
            
            .btn-home {
                font-size: 1rem;
                padding: 0.9rem 1.8rem;
            }
            
            .order-id-box {
                font-size: 1rem;
                padding: 1rem 1.2rem;
            }
        }
    </style>
</head>
<body>

<div class="confirm-card">
    <i class="bi bi-check-circle-fill"></i>
    <h1>Thank You!</h1>
    <p>Your order has been placed successfully and the payment has been completed.</p>

    <?php if ($order_id): ?>
        <div class="order-id-box">
            <i class="bi bi-receipt-cutoff"></i> Order ID: <strong><?php echo htmlspecialchars($order_id); ?></strong>
        </div>
    <?php endif; ?>

    <a href="user_dashboard.php" class="btn-home">
        <i class="bi bi-house-door-fill"></i> Back to Home
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>