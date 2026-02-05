<?php
session_start();
include("../config/db.php");

$order_id = $_GET['order_id'];

// Fetch order to show current payment info
$order_res = mysqli_query($conn, "
    SELECT o.*, c.name AS name
    FROM orders o
    JOIN customers c ON o.user_id = c.id
    WHERE o.id=$order_id
");
$order = mysqli_fetch_assoc($order_res);

if(isset($_POST['pay'])) {
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    mysqli_query($conn, "UPDATE orders SET payment_method='$method', status='Completed' WHERE id=$order_id");
    echo "<script>window.location.href='invoice.php?id=$order_id';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment | AreeMal</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
	<script src="../assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap');
        body { font-family: 'Inter', sans-serif; background: #0f0f0f; color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        
        .card { 
            background: rgba(255,255,255,0.05); border: 1px solid rgba(212,175,55,0.2); 
            padding: 40px; border-radius: 20px; width: 100%; max-width: 500px; text-align: center;
        }

        h2 { font-family: 'Playfair Display', serif; color: #D4AF37; margin-bottom: 30px; }
        .customer-name { color: #aaa; margin-bottom: 30px; display: block; }

        .payment-options { display: flex; flex-direction: column; gap: 15px; margin-bottom: 30px; }
        
        .radio-label {
            display: block; padding: 15px; border: 1px solid #333; border-radius: 10px; cursor: pointer; transition: 0.3s;
            text-align: left; display: flex; align-items: center;
        }
        .radio-label:hover { border-color: #D4AF37; background: rgba(212,175,55,0.05); }
        input[type="radio"] { margin-right: 15px; accent-color: #D4AF37; }

        .pay-btn {
            width: 100%; padding: 15px; background: linear-gradient(135deg, #D4AF37, #B8860B);
            border: none; border-radius: 50px; color: #fff; font-weight: 600; cursor: pointer; font-size: 16px;
        }
        .back-link { display: block; margin-top: 20px; color: #666; text-decoration: none; font-size: 14px; }
        .back-link:hover { color: #fff; }
    </style>
</head>
<body>

<div class="card">
    <h2>Payment Method</h2>
    <span class="customer-name">Order for: <?= $order['name'] ?></span>

    <form method="post">
        <div class="payment-options">
            <label class="radio-label">
                <input type="radio" name="method" value="Cash" required checked> 
                <span>💵 Cash on Delivery</span>
            </label>
            <label class="radio-label">
                <input type="radio" name="method" value="Card"> 
                <span>💳 Credit / Debit Card</span>
            </label>
            <label class="radio-label">
                <input type="radio" name="method" value="Online"> 
                <span>📱 Online Transfer</span>
            </label>
        </div>

        <button name="pay" class="pay-btn">Confirm Payment</button>
    </form>
    
    <a href="menu.php" class="back-link">Cancel and return to Menu</a>
</div>

</body>
</html>