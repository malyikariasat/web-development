<?php
session_start();
include("../config/db.php");

$order_id = $_GET['id'];

// Fetch order details
$order_res = mysqli_query($conn, "
    SELECT o.*, c.name AS name, c.phone AS phone, c.email AS email, c.address AS address 
    FROM orders o 
    JOIN customers c ON o.user_id = c.id 
    WHERE o.id=$order_id
");
$order = mysqli_fetch_assoc($order_res);

// Fetch order items
$items = mysqli_query($conn, "
    SELECT m.name, oi.quantity, oi.price 
    FROM order_items oi 
    JOIN menu m ON oi.menu_id = m.id 
    WHERE oi.order_id = $order_id
");

// --- DYNAMIC BACK BUTTON LOGIC ---
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'customer';

if ($role == 'admin') {
    $back_url = '../admin/orders.php';
    $btn_text = 'Back to Orders';
} else {
    $back_url = 'home.php';
    $btn_text = 'Back to Dashboard';
}
// ---------------------------------
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $order_id ?> | AreeMal</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap');
        
        body { 
            font-family: 'Courier Prime', monospace; 
            background: #222; 
            display: flex; justify-content: center; padding: 40px; 
            min-height: 100vh;
        }

        .invoice-box {
            background: #F5F1E8; 
            color: #1a1a1a;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 0 50px rgba(0,0,0,0.5);
            height: fit-content;
        }

        h2 { text-align: center; border-bottom: 2px dashed #000; padding-bottom: 20px; margin-bottom: 20px; }
        .info p { margin: 5px 0; font-size: 14px; }
        
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th { text-align: left; border-bottom: 1px solid #000; padding: 5px 0; }
        td { padding: 10px 0; border-bottom: 1px dashed #ccc; }
        
        .total { text-align: right; font-size: 20px; font-weight: bold; margin-top: 20px; border-top: 2px solid #000; padding-top: 10px; }
        .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #555; }
        .btn-group { text-align: center; margin-top: 30px; }
        
        .btn { 
            text-decoration: none; color: #000; border: 1px solid #000; 
            padding: 10px 20px; font-size: 12px; margin: 0 5px; transition: 0.3s; display: inline-block;
        }
        .btn:hover { background: #000; color: #fff; }

        @media print {
            .btn-group, body { background: #fff; }
            .invoice-box { box-shadow: none; padding: 0; width: 100%; }
            .btn-group { display: none; }
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <h2>AreeMal Cafe & Bakery</h2>
    
    <div class="info">
        <p><strong>Order ID:</strong> #<?= $order_id ?></p>
        <p><strong>Date:</strong> <?= isset($order['created_at']) ? date("Y-m-d", strtotime($order['created_at'])) : date("Y-m-d") ?></p>
        <p><strong>Order Type:</strong> <?= $order['payment_method'] ?></p>
        <p><strong>Customer:</strong> <?= $order['name'] ?></p>
        <p><strong>Status:</strong> <?= isset($order['status']) ? $order['status'] : 'Pending' ?></p>
    </div>

    <table>
        <tr><th>Item</th><th>Qty</th><th>Price</th></tr>
        <?php while($row = mysqli_fetch_assoc($items)) { ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['quantity']; ?></td>
            <td>Rs <?= $row['price'] * $row['quantity']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <div class="total">
        Total: Rs <?= $order['total_amount']; ?>
    </div>

    <div class="footer">
        <p>Thank you for your order!</p>
        <p>AreeMal Cafe - Freshly Baked Happiness</p>
    </div>

    <div class="btn-group">
        <a href="javascript:window.print()" class="btn">Print Invoice</a>
        <a href="<?= $back_url; ?>" class="btn"><?= $btn_text; ?></a>
    </div>
</div>

<script src="../assets/cursor.js"></script>
</body>
</html>