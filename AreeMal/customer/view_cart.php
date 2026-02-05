<?php
session_start();
include("../config/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart | AreeMal</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap');
        
        body { font-family: 'Inter', sans-serif; background: #0f0f0f; color: #fff; margin: 0; }
        
        /* HEADER */
        .header {
            background: rgba(20, 20, 20, 0.9);
            backdrop-filter: blur(20px);
            padding: 15px 40px;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(212,175,55,0.2);
            margin-bottom: 40px;
        }
        .logo-small { width: 45px; height: 45px; border-radius: 50%; border: 2px solid var(--primary-gold); object-fit: cover; }
        .brand-header { font-family: 'Playfair Display', serif; font-size: 22px; color: #D4AF37; font-weight: 700; margin-left: 10px; }
        
        .nav-link { color: #fff; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .nav-link:hover { color: #D4AF37; }

        .cart-container { width: 90%; max-width: 800px; margin: 0 auto; padding-bottom: 50px; }
        
        h2 { font-family: 'Playfair Display', serif; color: #D4AF37; margin-bottom: 30px; font-size: 36px; text-align: center; }

        .cart-item {
            display: flex; align-items: center; background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1); padding: 15px; margin-bottom: 15px; border-radius: 12px;
        }
        .item-img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; margin-right: 20px; }
        .item-details { flex: 1; }
        .item-name { font-weight: 600; font-size: 18px; color: #fff; }
        .item-meta { color: #aaa; font-size: 14px; margin-top: 5px; }
        .item-price { font-weight: 700; color: #D4AF37; font-size: 18px; }

        .total-section { text-align: right; margin-top: 30px; border-top: 1px solid #333; padding-top: 20px; font-size: 24px; font-family: 'Playfair Display'; }

        .actions { display: flex; justify-content: space-between; margin-top: 40px; }
        .btn { padding: 15px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-outline { border: 2px solid #D4AF37; color: #D4AF37; }
        .btn-outline:hover { background: #D4AF37; color: #000; }
        .btn-fill { background: linear-gradient(135deg, #D4AF37, #B8860B); color: #fff; border: none; }
        .btn-fill:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(212,175,55,0.3); }

        .empty-cart { text-align: center; color: #666; margin-top: 50px; font-size: 18px; }
    </style>
</head>
<body>

    <header class="header">
        <a href="home.php" style="text-decoration: none; display: flex; align-items: center;">
            <img src="../assets/images/logo.jpeg" alt="Logo" class="logo-small">
            <span class="brand-header">AreeMal</span>
        </a>
        <a href="menu.php" class="nav-link">← Back to Menu</a>
    </header>

    <div class="cart-container">
        <h2>Your Shopping Cart</h2>

        <?php
        if (empty($_SESSION['cart'])) {
            echo "<div class='empty-cart'>Your cart is currently empty.<br><br><a href='menu.php' class='btn btn-outline'>Browse Menu</a></div>";
            exit;
        }

        $total = 0;
        foreach ($_SESSION['cart'] as $id => $qty) {
            $item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM menu WHERE id=$id"));
            $price = $item['price'];
            $subtotal = $price * $qty;
            $total += $subtotal;
        ?>
           <div class="cart-item">
                <img src="../assets/images/<?= $item['image']; ?>" class="item-img">
                <div class="item-details">
                    <div class="item-name"><?= $item['name']; ?></div>
                    <div class="item-meta">Quantity: <?= $qty ?></div>
                </div>
                <div class="item-price">Rs <?= $subtotal ?></div>
           </div>
        <?php } ?>

        <div class="total-section">
            Total: <span style="color: #D4AF37;">Rs <?= $total ?></span>
        </div>

        <div class="actions">
            <a href='menu.php' class="btn btn-outline">← Continue Shopping</a>
            <a href='checkout.php' class="btn btn-fill">Proceed to Checkout →</a>
        </div>
    </div>

    <script src="../assets/cursor.js"></script>
</body>
</html>