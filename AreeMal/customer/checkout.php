<?php
session_start();
include("../config/db.php");
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | AreeMal</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap');
        
        body { font-family: 'Inter', sans-serif; background: #0f0f0f; color: #fff; padding: 50px 20px; }
        .container { max-width: 900px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        
        h2 { font-family: 'Playfair Display', serif; color: #D4AF37; margin-bottom: 20px; }

        .summary-box { background: rgba(255,255,255,0.05); padding: 30px; border-radius: 16px; height: fit-content; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { text-align: left; color: #aaa; padding-bottom: 10px; border-bottom: 1px solid #333; font-weight: 500; }
        td { padding: 15px 0; border-bottom: 1px solid #222; font-size: 14px; }
        .total-row { font-size: 20px; font-weight: 700; color: #D4AF37; border-top: 2px solid #333; }

        label { display: block; margin-bottom: 8px; color: #ccc; font-size: 14px; }
        input, textarea {
            width: 100%; padding: 12px; background: #1a1a1a; border: 1px solid #333; 
            border-radius: 8px; color: #fff; margin-bottom: 20px; font-family: 'Inter';
        }
        input:focus, textarea:focus { outline: none; border-color: #D4AF37; }
        
        button {
            width: 100%; padding: 15px; background: linear-gradient(135deg, #D4AF37, #B8860B);
            border: none; border-radius: 8px; color: #fff; font-weight: 600; cursor: pointer; font-size: 16px;
        }
        button:hover { opacity: 0.9; }

        @media(max-width: 768px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="container">
    
    <div class="summary-box">
        <h2>Order Summary</h2>
        <table>
            <tr><th>Item</th><th>Qty</th><th>Price</th></tr>
            <?php
            foreach($_SESSION['cart'] as $id => $qty) {
                $item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM menu WHERE id=$id"));
                $subtotal = $item['price'] * $qty;
                $total += $subtotal;
            ?>
            <tr>
                <td><?= $item['name']; ?></td>
                <td><?= $qty; ?></td>
                <td>Rs <?= $subtotal; ?></td>
            </tr>
            <?php } ?>
        </table>
        <div class="total-row">Total: Rs <?= $total; ?></div>
    </div>

    <div class="form-box">
        <h2>Delivery Details</h2>
        <form method="post" action="place_order.php">
            <label>Full Name</label>
            <input type="text" name="name" required placeholder="John Doe">

            <label>Phone Number</label>
            <input type="text" name="phone" required placeholder="0300 1234567">

            <label>Email Address</label>
            <input type="email" name="email" placeholder="john@example.com">

            <label>Delivery Address</label>
            <textarea name="address" rows="4" placeholder="House #, Street..."></textarea>

            <button>Confirm & Place Order</button>
        </form>
    </div>

</div>

<script src="../assets/cursor.js"></script>
</body>
</html>